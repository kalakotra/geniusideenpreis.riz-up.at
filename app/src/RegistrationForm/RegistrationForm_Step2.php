<?php

namespace app\RegistrationForm;

use SilverStripe\Control\Controller;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FileField;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\HeaderField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\NumericField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;
use SilverStripe\Forms\TextField;
use SilverStripe\Model\List\SS_List;
use SilverStripe\MultiForm\Models\MultiFormStep;
use SilverStripe\ORM\FieldType\DBField;
use UncleCheese\DisplayLogic\Forms\Wrapper;

class RegistrationForm_Step2 extends MultiFormStep {

    use RegistrationStepSequence;

    /** Progress list group, see RegistrationForm::$step_groups */
    private static $step_group = 'personal';

    public function getFields(): FieldList {

        $myRegions = RegistrationOptions::regions();

        $controller = Controller::curr();
        $cvFiles = $this->getUploadedCV();
        $cvHtml = '';
        if ($cvFiles->count() > 0 && $controller) {
            $cvHtml = singleton(RegistrationForm_Step3::class)
                ->listUploadedFiles($controller, $cvFiles, $this->getSession()->Hash);
        }
        $cvField = FileField::create('Lebenslauf', 'Datei auswählen');
        $cvField->getValidator()->setAllowedExtensions(['pdf', 'doc', 'docx']);
        $cvField->getValidator()->setAllowedMaxFileSize('5m');

        $fields = FieldList::create(
            HeaderField::create('header', 'Persönliche Daten'),
            LiteralField::create('', '
                <div class="row">
					<div class="col-12 col-lg-8">
						<span class="smallTextInForm">
							Bitte geben Sie Ihre persönlichen Daten ein.
						</span>
					</div>
					<div class="col-12 col-lg-4 text-right">
						<span class="smallTextInForm floatRight marginRight105">* Pflichtfeld</span>
					</div>
				</div>
            ')->addExtraClass('w-100'),
            OptionsetField::create("Anrede", "Anrede *", singleton('Project')->dbObject('Anrede')->enumValues()),
            TextField::create('AkademischerGrad', "Titel vorangestellt"),
            
            TextField::create('Vorname', 'Vorname *'),
            TextField::create('Nachname', 'Nachname *'),
            TextField::create('AkademischerGradSufix', "Titel nachgestellt"),
            TextField::create('Firma', "Firma"),
            TextField::create('Abteilung', "Abteilung"),
            TextField::create('Strasse', 'Straße, Hausnummer *'),
            TextField::create('PLZ', 'PLZ *')->setMaxLength(4),
            TextField::create('Ort', 'Ort *'),

            DropdownField::create('Bezirk', 'Bezirk *', $myRegions)->setEmptyString('Bitte wählen'),
            NumericField::create('Telefonnummer', 'Telefon *')
                ->setHTML5(true)
                ->setDescription('(bitte nur Zahlen eingeben)'),
            TextField::create("Website", "Website"),
            EmailField::create('Email', 'E-Mail *'),
            EmailField::create('Email2', 'E-Mail *')->setDescription('Bitte geben Sie Ihre E-Mail-Adresse erneut ein.'),

            HeaderField::create('header', 'Kurz-Lebenslauf *'),
            LiteralField::create('', '<div><span class="smallTextInForm">Bitte laden Sie hier Ihren Lebenslauf hoch. Erforderlicher Inhalt: Angaben zur Person, Ausbildung, relevante Berufserfahrung, relevante Projekterfahrung, falls vorhanden: Publikationsliste bzw. Empfehlungen</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateigröße: max. 5 MB pro Datei</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateiformate: pdf, doc, docx</span></div>'),
            $cvField,
            LiteralField::create('uploadedCV', $cvHtml),

            HeaderField::create('header', 'RIZ UP GENIUS'),
            DropdownField::create('WettbewerbAufmerksam',
                                        'Wie sind Sie auf den RIZ UP GENIUS aufmerksam geworden?',
                                        singleton(\Project::class)->dbObject('WettbewerbAufmerksam')->enumValues()
                                    )->addExtraClass('no-grid'),
            OptionsetField::create('RizUpKunde', 'Sind Sie bereits RIZ UP Kundin / RIZ UP Kunde? *', ['1' => 'Ja', '0' => 'Nein'])
                ->addExtraClass('no-grid'),
            Wrapper::create(
                DropdownField::create('RizUpBezirk', 'Wenn ja, in welchem Bezirk? *', RegistrationOptions::rizUpRegions())
                    ->setEmptyString('Bitte wählen'),
                DropdownField::create('RizUpBerater', 'Wenn ja, wer ist Ihre RIZ UP Beraterin / Ihr RIZ UP Berater? *', RegistrationOptions::rizUpBerater())
                    ->setEmptyString('Bitte wählen'),
            )
                ->addExtraClass('no-grid')
                ->displayIf('RizUpKunde')->isEqualTo('1')->end(),
            
            
            HeaderField::create('header', 'Teammitglieder'),
            LiteralField::create('info', '<p class="smallTextInForm">Bei Teamprojekten - bitte geben Sie die persönlichen Daten aller Teammitglieder an. Diese erfassen Sie in den nächsten Schritten.</p>')->addExtraClass('w-100'),
            DropdownField::create('Teammitglieder', 'Wie viele weitere Mitglieder sind in Ihrem Team?', ['1'=>'1 Teammitglied', '2'=>'2 Teammitglieder', '3'=>'3 Teammitglieder', '4'=>'4 Teammitglieder', '5'=>'5 Teammitglieder'])->addExtraClass('no-grid')->setEmptyString('Bitte wählen'),

        );
        return $fields;
    }

    public function getValidator()
    {
        return RequiredFieldsValidator::create(array(
            'Anrede',
            'Vorname',
            'Nachname',
            'Strasse',
            'PLZ',
            'Ort',
            'Bezirk',
            'Telefonnummer',
            'Email',
            'Email2',
            'RizUpKunde',
        ));
    }

    /**
     * Runs on "Weiter": stores a newly selected CV (FileGroup GROUP_CV), then
     * checks e-mail repeat, CV and the RIZ UP customer details.
     */
    public function validateStep(array $data, Form $form): bool
    {
        RegistrationFormFiles::storeSingleUpload((int) $this->SessionID, RegistrationFormFiles::GROUP_CV, 'Lebenslauf');

        if (($data['Email'] ?? '') !== ($data['Email2'] ?? '')) {
            $form->sessionMessage('Die E-Mail-Adressen stimmen nicht überein.', 'bad');
            return false;
        }

        if ($this->getUploadedCV()->count() === 0) {
            $form->sessionMessage('Bitte laden Sie Ihren Kurz-Lebenslauf hoch.', 'bad');
            return false;
        }

        if (($data['RizUpKunde'] ?? '') === '1' && (empty($data['RizUpBezirk']) || empty($data['RizUpBerater']))) {
            $form->sessionMessage('Bitte geben Sie Bezirk und Beraterin / Berater von RIZ UP an.', 'bad');
            return false;
        }

        return true;
    }

    public function getUploadedCV(): SS_List
    {
        return RegistrationFormFiles::get()->filter([
            'MultiFormSessionID' => (int) $this->SessionID,
            'FileGroup' => RegistrationFormFiles::GROUP_CV,
        ]);
    }

    public function getTitle() {
        return '2';
    }

    public function getContent() {
        $controller = Controller::curr();
        if ($controller) {
            return DBField::create_field('HTMLText', $controller->Step2Text);
        }
    }

}