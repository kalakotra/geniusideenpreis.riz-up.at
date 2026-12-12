<?php

namespace app\RegistrationForm;

use SilverStripe\Control\Controller;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FileField;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\HeaderField;
use SilverStripe\Forms\HiddenField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\UrlField;
use SilverStripe\MultiForm\Models\MultiFormStep;
use SilverStripe\ORM\FieldType\DBField;

class RegistrationForm_Step3 extends MultiFormStep {

    use RegistrationStepSequence;

    /** Progress list group, see RegistrationForm::$step_groups */
    private static $step_group = 'files';

    public function getFields(): FieldList {
        $stepID = null;
        $controller = Controller::curr();
        if ($controller) {
            $request = $controller->getRequest();
            if ($request) {
                $stepID = $request->getVar('StepID');
            }
        }

        $uploaded = $this->getUploadedFiles();
        $noFiles = '<p class="smallTextInForm">Es wurden noch keine Dateien hochgeladen.</p>';
        $listHtml = function (int $group) use ($controller, $uploaded, $noFiles) {
            $files = $uploaded->filter('FileGroup', $group);
            return $files->count() > 0
                ? $this->listUploadedFiles($controller, $files, $this->getSession()->Hash)
                : $noFiles;
        };

        $fields = FieldList::create(
            HeaderField::create('header', 'Dateienupload'),
            LiteralField::create('', '<div><span class="smallTextInForm">Bitte beachten Sie unbedingt die Dateigröße sowie das Dateiformat. Die Beschreibung Ihrer Geschäftsidee ist ein Pflichtfeld!</span></div>'),

            HeaderField::create('header', 'Ideen-Beschreibung *'),
            LiteralField::create('', '<div><span class="smallTextInForm">Unterlagen zur Idee mit Beantwortung der wichtigsten Fragen zu Innovationsgrad / Marktpotenzial / Nutzen für Kundinnen und Kunden / Realisierbarkeit.</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateigröße: max. 5 MB pro Datei</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateiformate: pdf, doc, docx, jpg, jpeg, gif, mp3, mp4, xls, xlsx, ppt, pptx, pps</span></div>'),
            $upload1 = FileField::create('Dokumente[]', ''),
            LiteralField::create('myUploadedDocuments', $listHtml(RegistrationFormFiles::GROUP_IDEA)),

        );

        foreach ([RegistrationFormFiles::GROUP_WEITERE, RegistrationFormFiles::GROUP_URKUNDE] as $group) {
            $fields->merge($this->categorizedUploadFields($group, $uploaded, $listHtml($group)));
        }

        $fields->merge([
            HeaderField::create('header', 'Video'),
            UrlField::create('VideoURL', 'Bitte geben Sie hier den Link zu Ihrem Video an:')
                ->setMaxLength(255)
                ->setAttribute('placeholder', 'https://'),

            HiddenField::create('StepID', null, $stepID),
        ]);

        $upload1->getValidator()->allowedExtensions = array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'gif', 'mp3', 'mp4', 'xls', 'xlsx', 'ppt', 'pps', 'pptx');
        $upload1->getValidator()->setAllowedMaxFileSize('5m');

        // the idea description is required: script.js disables "Weiter" while forceError exists
        if ($uploaded->filter('FileGroup', RegistrationFormFiles::GROUP_IDEA)->count() == 0) {
            $fields->push(
                HiddenField::create('forceError', null, '1')
            );
        }

        return $fields;
    }

    /**
     * Upload groups where every document gets a Dokumentart: one file per upload
     * (choose the Dokumentart first), max. RegistrationFormFiles::MAX_CATEGORIZED_FILES.
     * Also used by PageController::doUploadProjectFiles_Step3().
     *
     * @return array<int,array{title:string,text:string,fileField:string,categoryField:string,categories:array,extensions:string[],limitText:string}>
     */
    public static function categorizedUploads(): array
    {
        return [
            RegistrationFormFiles::GROUP_WEITERE => [
                'title' => 'Weitere Einreichdokumente - optional',
                'text' => 'Bitte laden Sie etwaige weitere Unterlagen hier hoch und wählen Sie für jedes Dokument die passende Kategorie.',
                'fileField' => 'WeitereDokument',
                'categoryField' => 'WeitereDokumentart',
                'categories' => RegistrationOptions::dokumentarten(),
                'extensions' => ['pdf', 'docx', 'pptx', 'xlsx', 'jpg', 'jpeg', 'png'],
                'limitText' => 'weitere Dokumente',
            ],
            RegistrationFormFiles::GROUP_URKUNDE => [
                'title' => 'Urkunden',
                'text' => 'Falls Ihre Geschäftsidee bereits geschützt ist oder gerade geschützt wird, laden Sie hier bitte die Anmeldung, Urkunde oder andere Unterlagen dazu hoch und wählen Sie für jedes Dokument die passende Kategorie.',
                'fileField' => 'UrkundeDokument',
                'categoryField' => 'UrkundeDokumentart',
                'categories' => RegistrationOptions::urkundenarten(),
                'extensions' => ['pdf', 'doc', 'docx'],
                'limitText' => 'Urkunden',
            ],
        ];
    }

    private function categorizedUploadFields(int $group, $uploaded, string $listHtml): array
    {
        $config = self::categorizedUploads()[$group];
        $max = RegistrationFormFiles::MAX_CATEGORIZED_FILES;

        $fields = [
            HeaderField::create('header', $config['title']),
            LiteralField::create('', '<div><span class="smallTextInForm">' . $config['text'] . ' Sie können max. ' . $max . ' Dokumente hochladen.</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateigröße: max. 5 MB pro Datei</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateiformate: ' . implode(', ', $config['extensions']) . '</span></div>'),
        ];

        if ($uploaded->filter('FileGroup', $group)->count() < $max) {
            $fields[] = DropdownField::create($config['categoryField'], 'Dokumentart', $config['categories'])
                ->setEmptyString('Bitte Dokumentart auswählen')
                ->addExtraClass('no-grid');
            $fields[] = $fileField = FileField::create($config['fileField'], '');
            $fileField->getValidator()->setAllowedExtensions($config['extensions']);
            $fileField->getValidator()->setAllowedMaxFileSize('5m');
        } else {
            $fields[] = LiteralField::create('', '<p class="smallTextInForm">Sie haben die maximale Anzahl an ' . $config['limitText'] . ' hochgeladen.</p>');
        }
        $fields[] = LiteralField::create('myUploadedDocuments' . $group, $listHtml);

        return $fields;
    }

    public function getExtraActions() {
        return FieldList::create(
            FormAction::create('doUploadProjectFiles_Step3', 'Hochladen')->addExtraClass("btn btn-warning btn-block"),
        );
    }

    public function getUploadedFiles() {
        return RegistrationFormFiles::get()->filter('MultiFormSessionID', $this->getSession()->ID);;
    }

    public function listUploadedFiles($controller, $fileList, $sessionHash) {
        $myHtml = '<div class="row">';
        foreach ($fileList as $key => $value) {
            $myHtml .= '<div class="pt-2 pb-2 col-12 col-md-6 mt-3 uploadedFileHolder">
                            <div class="p-3 h100">
                                <div class="row h100">
                                    <div class="col-4">
                                        <div class="text-center "><img src="'.$controller->ThemeDir().'/images/file-icons/'.pathinfo((string) ($value->generatedPath() ?? ''), PATHINFO_EXTENSION).'.png" /></div>
                                    </div>
                                    <div class="col-8">
                                        <div class="fileName smallTextInForm">
                                            '.htmlspecialchars((string) $value->Title).'
                                            '.($value->Category ? '<br /><strong>'.htmlspecialchars((string) $value->Category).'</strong>' : '').'
                                            <br />
                                            '.$value->getSize().'
                                        </div>
                                    </div>
                                    <div class=" smallTextInForm col-12 text-right align-self-bottom">
                                        Löschen <a href="'.$controller->Link('deleteRegistrationDocument/' . $value->ID . '/' . $sessionHash).'" class="youSure"><img src="'.$controller->ThemeDir().'/images/delete.png" alt="Delete" /></a>
                                    </div>
                                </div>
                            </div>
                    </div>';
        }
        $myHtml .= '</div>';
        return $myHtml;
    }

    public function getTitle() {
        return '3';
    }

    public function getContent() {
        $controller = Controller::curr();
        if ($controller) {
            return DBField::create_field('HTMLText', $controller->Step3Text);
        }
    }

}