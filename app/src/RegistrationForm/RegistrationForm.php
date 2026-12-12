<?php

namespace app\RegistrationForm;

use Project;
use SilverStripe\Assets\File;
use SilverStripe\Assets\Upload;
use SilverStripe\Control\Email\Email;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Dev\Debug;
use SilverStripe\Forms\Form;
use SilverStripe\Model\ArrayData;
use SilverStripe\Model\List\ArrayList;
use SilverStripe\MultiForm\Forms\MultiForm;
use SilverStripe\MultiForm\Models\MultiFormStep;
use SilverStripe\Security\Member;
use SilverStripe\SiteConfig\SiteConfig;

class RegistrationForm extends MultiForm {
    /** Flow: Geschäftsidee (Step1) → Persönliche Daten (Step2, TeamMember1..n) → Dateienupload (Step3) → Zusammenfassung (Step4) */
    private static $start_step = RegistrationForm_Step1::class;

    /**
     * Ordered step classes for a session. Team member steps are inserted after
     * Step2 according to its "Teammitglieder" answer (max. TeamMember::MAX_MEMBERS).
     *
     * @return string[]
     */
    public static function stepSequence(int $sessionID): array
    {
        $memberCount = 0;
        if ($sessionID) {
            $personalStep = RegistrationForm_Step2::get()->filter('SessionID', $sessionID)->first();
            $data = $personalStep ? $personalStep->loadData() : null;
            if (is_array($data) && !empty($data['Teammitglieder'])) {
                $memberCount = min((int) $data['Teammitglieder'], RegistrationForm_TeamMember::MAX_MEMBERS);
            }
        }

        $sequence = [RegistrationForm_Step1::class, RegistrationForm_Step2::class];
        for ($i = 1; $i <= $memberCount; $i++) {
            $sequence[] = RegistrationForm_TeamMember::class . $i;
        }
        $sequence[] = RegistrationForm_Step3::class;
        $sequence[] = RegistrationForm_Step4::class;

        return $sequence;
    }

    /**
     * Groups shown in the progress list (MultiFormProgressList.ss), in display order.
     * Each step declares its group via its own `step_group` config, so several
     * steps (e.g. one step per team member) appear under one heading.
     */
    private static $step_groups = [
        'idea' => 'Geschäftsidee',
        'personal' => 'Persönliche Daten',
        'files' => 'Dateienupload',
        'summary' => 'Zusammenfassung',
    ];

    /**
     * Progress list entries: one per group, with LinkingMode
     * 'current' (group of the current step), 'completed' (before it) or 'upcoming'.
     */
    public function getStepGroups(): ArrayList
    {
        $groups = $this->config()->get('step_groups');
        $currentKey = $this->getCurrentStep()->config()->get('step_group');
        $currentIndex = array_search($currentKey, array_keys($groups), true);

        $list = ArrayList::create();
        $index = 0;
        foreach ($groups as $key => $title) {
            if ($currentIndex === false || $index > $currentIndex) {
                $mode = 'upcoming';
            } elseif ($index === $currentIndex) {
                $mode = 'current';
            } else {
                $mode = 'completed';
            }
            $list->push(ArrayData::create([
                'Key' => $key,
                'Title' => $title,
                'LinkingMode' => $mode,
            ]));
            $index++;
        }
        return $list;
    }

    /**
     * Override: Form::__construct() restores the submitted data after a failed
     * validation (restoreFormState), but MultiForm::__construct() afterwards
     * calls loadDataFrom() with the *saved* step data, which overwrites the
     * user's input (and clears fields missing from the saved data).
     * Re-apply the submitted data so it wins over the saved step data.
     */
    public function __construct($controller, $name)
    {
        parent::__construct($controller, $name);

        $data = $this->getSessionData();
        if (is_array($data) && $data) {
            $this->loadDataFrom($data, Form::MERGE_AS_INTERNAL_VALUE);
        }
    }

    /**
     * Override: multiform 4.0.0 prev() picks the *last saved step of the session*
     * (i.e. the current step itself), so "back" just reloads the same step.
     * Resolve the actual previous step by class instead.
     */
    public function prev(array $data, Form $form)
    {
        $this->save($form->getData());

        $currentStep = $this->getCurrentStep();
        $prevStep = $currentStep->getPreviousStepFromDatabase();

        if (!$prevStep instanceof MultiFormStep) {
            $this->controller->redirectBack();
            return false;
        }

        $this->setCurrentStep($prevStep);

        return $this->controller->redirect($prevStep->Link());
    }

    public function finish(array $data, Form $form): bool {
        parent::finish($data, $form);

        // only steps of the current flow: team member steps left over from a
        // larger "Teammitglieder" answer must not end up in the project
        $steps = MultiFormStep::get()->filter([
            'SessionID' => $this->session->ID,
            'ClassName' => self::stepSequence((int) $this->session->ID),
        ]);

        if($steps) {
            // team member steps hold their own Vorname, Email, ... and become TeamMember records
            $memberSteps = [];
            $projectSteps = [];
            foreach ($steps as $step) {
                if ($step instanceof RegistrationForm_TeamMember) {
                    $memberSteps[$step->getMemberIndex()] = $step;
                } else {
                    $projectSteps[] = $step;
                }
            }
            ksort($memberSteps);

            $allData = $this->mergeStepData($projectSteps);
            if (!$allData) {
                return false;
            }


            // save $allDate to Project 
            $myProject = \Project::create();
            $myProject->Completed = 1;
            $myProject->write();
            $myCompetition = $this->getActiveCompetition();
            $myProject->CompetitionID = $myCompetition->ID;
            $myProject->update($allData);
            // Bezirk/Berater only count for RIZ UP customers (the fields stay filled when switching to "Nein")
            if (!$myProject->RizUpKunde) {
                $myProject->RizUpBezirk = null;
                $myProject->RizUpBerater = null;
            }
            $myProject->write();

            $membersByFileGroup = [];
            foreach ($memberSteps as $index => $memberStep) {
                $member = \TeamMember::create();
                $member->update($memberStep->getMemberData());
                $member->Sort = $index;
                $member->ProjectID = $myProject->ID;
                $member->write();
                $membersByFileGroup[$memberStep->getCVFileGroup()] = $member;
            }

            // move files to project folder
            // project files (applicant CV, idea, Urkunden, weitere) plus the CVs of the
            // current team members; CVs of members dropped by a smaller
            // "Teammitglieder" answer are skipped
            $myFiles = RegistrationFormFiles::get()->filter([
                'MultiFormSessionID' => $this->session->ID,
                'FileGroup' => array_merge([
                    RegistrationFormFiles::GROUP_IDEA,
                    RegistrationFormFiles::GROUP_CV,
                    RegistrationFormFiles::GROUP_URKUNDE,
                    RegistrationFormFiles::GROUP_WEITERE,
                ], array_keys($membersByFileGroup)),
            ]);
            $randomString = $myProject->ID."-".substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 4);
            foreach ($myFiles as $file) {
                $oldPath = $file->generatedPath();
                
                $newPath = ASSETS_PATH . "/projects/" . $myCompetition->ShortCode . "/" .$randomString . "/" . $file->FileGroup . "/" . $file->FileName;
                if (!file_exists(dirname($newPath))) {
                    //mkdir(dirname($newPath), 0755, true);
                }
                //rename($oldPath, $newPath);

                // optionally update file record with new path or project association
                $fileClass = File::get_class_for_file_extension(File::get_file_extension($newPath));
                $newFile = Injector::inst()->create($fileClass);
                $newFile->setFromLocalFile($oldPath, "projects/" . $myCompetition->ShortCode . "/" .$randomString . "/" . $file->FileGroup . "/" . $file->FileName);
                $newFile->write();
                $newFile->publishFile();

                if ($file->FileGroup == 1) {
                    $myProject->Dokumente()->add($newFile);
                } elseif ($file->FileGroup == 2) {
                    $myProject->Lebenslaufs()->add($newFile);
                } elseif ($file->FileGroup == 3) {
                    $myProject->Urkunden()->add($newFile, ['Dokumentart' => $file->Category]);
                } elseif ($file->FileGroup == RegistrationFormFiles::GROUP_WEITERE) {
                    $myProject->WeitereDokumente()->add($newFile, ['Dokumentart' => $file->Category]);
                } elseif (isset($membersByFileGroup[$file->FileGroup])) {
                    $member = $membersByFileGroup[$file->FileGroup];
                    $member->LebenslaufID = $newFile->ID;
                    $member->write();
                }
            }

            $myProject->write();

            // send email to user
            $this->sendEmailToUser($myProject);
            // send email to admin
            $this->sendEmailToAdmin($myProject);

        }

        //$this->session->delete();

        $this->controller->redirect($this->controller->Link() . 'registrationfinished');

        return true;
    }

    public function sendEmailToUser(Project $myProject) {
        $config = SiteConfig::current_site_config();
            
        $email = Email::create();
        $email->setFrom("genius@riz-up.at");

        $email->setSubject($config->MemberNewProjectTitle); 
        $messageBody = str_replace(
            "{PROJECT_TITLE}",
            (string)($myProject->IdeenTitle ?? ''),
            (string)($config->MemberNewProject ?? '')
        );

        $messageBody = str_replace("{PROJECT_STATUS}", (string)($myProject->Status ?? ''), $messageBody);
        
        $email->setBody($messageBody);
        
        
        $email->setTo($myProject->Email);
        $email->send();
    }

    public function sendEmailToAdmin(Project $myProject) {
        $config = SiteConfig::current_site_config(); 

			$email = new Email();
			 
	        $email->setFrom("genius@riz-up.at"); 
	        $email->setSubject($config->AdminNewProjectTitle ." ". $myProject->IdeenTitle); 
	        $messageBody = str_replace("{PROJECT_TITLE}", (string)($myProject->IdeenTitle ?? ''), (string)($config->AdminNewProject ?? ''));
	        $messageBody = str_replace("{PROJECT_STATUS}", (string)($myProject->Status ?? ''), $messageBody);
	        $messageBody = str_replace("{PROJECT_NUMBER}", (string)($myProject->ProjectNumber ?? ''), $messageBody);
	        $projectDetails = '<p>
	        						<strong>Project details:</strong><br />
	        					</p>
	        					<p>
	        						'.$myProject->Anrede.', '.$myProject->Vorname.', '.$myProject->Nachname.'
	        					</p>
	        					<p>
	        						'.$myProject->PLZ.', '.$myProject->Ort.'
	        					</p>
	        					<p>
	        						'.$myProject->KurzBeschreibung.'
	        					</p>
	        					';
	        $messageBody = str_replace("{PROJECT_DETAILS}", (string)($projectDetails ?? ''), $messageBody);
		    $email->setBody($messageBody);
	        
			
			$getMembers = Member::get()
                ->filter([
                    'Email:not' => ['admin', 'admin1'],
                    'NoAdminEmails' => 0,
                    'Groups.ID' => 2
                ])
            ; //->exclude(["Email"=>"admin", "Email"=>"admin1"])->innerJoin("Group_Members", "MemberID=Member.ID AND GroupID='2'");
			$allEmails = "";
	        if ($getMembers->count() > 0) {
	        	foreach ($getMembers as $key => $value) {
	        		if(filter_var($value->Email, FILTER_VALIDATE_EMAIL)) {
                        $allEmails .= $value->Email."<br>";
                        $email->setTo($value->Email);
                        //$email->setTo("kalakotra@gmail.com");
                        $email->send();
                    }
	        	}
	        }
    }

    private function mergeStepData(iterable $steps): array
    {
        $allData = [];

        foreach ($steps as $step) {
            $stepData = $step->loadData();
            if (is_array($stepData)) {
                $allData = array_merge($allData, $stepData);
            }
        }

        return $allData;
    }

    public function getAllCompetitions() {
        return \Competition::get();
    }

    public function getActiveCompetition() {
        return $this->getAllCompetitions()->filter(array("Active"=>"1"))->First();
    }
}