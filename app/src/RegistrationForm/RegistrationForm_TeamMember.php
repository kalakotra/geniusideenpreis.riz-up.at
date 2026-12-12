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
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;
use SilverStripe\Model\List\SS_List;
use SilverStripe\MultiForm\Models\MultiFormStep;
use SilverStripe\ORM\FieldType\DBField;

/**
 * Personal data of one additional team member (one step per member).
 * Concrete steps are RegistrationForm_TeamMember1..5, which only set $member_index,
 * because multiform tracks steps by class name. On finish every step becomes
 * a \TeamMember record of the project (see RegistrationForm::finish()).
 */
class RegistrationForm_TeamMember extends MultiFormStep
{
    use RegistrationStepSequence;

    public const MAX_MEMBERS = 5;

    /** RegistrationFormFiles.FileGroup of member n's CV is CV_FILE_GROUP_OFFSET + n */
    public const CV_FILE_GROUP_OFFSET = 10;

    private static $step_group = 'personal';

    private static $member_index = 1;

    /** Step data keys that are \TeamMember db fields */
    private static $member_fields = [
        'Anrede', 'AkademischerGrad', 'Vorname', 'Nachname', 'AkademischerGradSufix',
        'Firma', 'Abteilung', 'Branche', 'Strasse', 'PLZ', 'Ort', 'Bezirk',
        'Telefonnummer', 'Email', 'Website',
    ];

    public function getMemberIndex(): int
    {
        return (int) $this->config()->get('member_index');
    }

    public function getCVFileGroup(): int
    {
        return self::CV_FILE_GROUP_OFFSET + $this->getMemberIndex();
    }

    public function getFields(): FieldList
    {
        $n = $this->getMemberIndex();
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

        return FieldList::create(
            HeaderField::create('header', 'Persönliche Daten - Teammitglied ' . $n),
            LiteralField::create('', '
                <div class="row">
                    <div class="col-12 col-lg-8">
                        <span class="smallTextInForm">
                            Bei Teamprojekten - bitte geben Sie die persönlichen Daten für Ihre Teammitglieder an und laden Sie deren Lebensläufe hoch.
                        </span>
                    </div>
                    <div class="col-12 col-lg-4 text-right">
                        <span class="smallTextInForm floatRight marginRight105">* Pflichtfeld</span>
                    </div>
                </div>
            ')->addExtraClass('w-100'),
            OptionsetField::create('Anrede', 'Anrede *', singleton(\TeamMember::class)->dbObject('Anrede')->enumValues()),
            TextField::create('AkademischerGrad', 'Titel vorangestellt')->setMaxLength(100),
            TextField::create('Vorname', 'Vorname *')->setMaxLength(50),
            TextField::create('Nachname', 'Nachname *')->setMaxLength(100),
            TextField::create('AkademischerGradSufix', 'Titel nachgestellt')->setMaxLength(100),
            TextField::create('Firma', 'Firma')->setMaxLength(100),
            TextField::create('Abteilung', 'Abteilung')->setMaxLength(100),
            DropdownField::create('Branche', 'Branche *', RegistrationOptions::branchen())
                ->setEmptyString('Bitte wählen')
                ->setDescription('Wenn Sie noch keine Firma gegründet haben, ordnen Sie bitte Ihre Geschäftsidee einer Branche zu.'),
            TextField::create('Strasse', 'Straße, Hausnummer *')->setMaxLength(100),
            TextField::create('PLZ', 'Postleitzahl *')->setMaxLength(4),
            TextField::create('Ort', 'Ort *')->setMaxLength(100),
            DropdownField::create('Bezirk', 'Bezirk *', RegistrationOptions::regions())->setEmptyString('Bitte wählen'),
            TextField::create('Telefonnummer', 'Mobiltelefon *')
                ->setMaxLength(30)
                ->setDescription('Bitte geben Sie eine gültige Telefonnummer im Format +43123456789 ein.'),
            EmailField::create('Email', 'E-Mail *')->setMaxLength(100),
            EmailField::create('Email2', 'E-Mail *')->setDescription('Bitte geben Sie Ihre E-Mail-Adresse erneut ein.'),
            TextField::create('Website', 'Webseite')->setMaxLength(250),

            HeaderField::create('header', 'Kurz-Lebenslauf *'),
            LiteralField::create('', '<div><span class="smallTextInForm">Bitte laden Sie hier den Lebenslauf des Teammitglieds hoch. Erforderlicher Inhalt: Angaben zur Person, Ausbildung, relevante Berufserfahrung, relevante Projekterfahrung, falls vorhanden: Publikationsliste bzw. Empfehlungen</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateigröße: max. 5 MB pro Datei</span>
            <br>
            <span class="smallTextInForm fw-bold">Dateiformate: pdf, doc, docx</span></div>'),
            $cvField,
            LiteralField::create('uploadedCV', $cvHtml),
        );
    }

    public function getValidator()
    {
        return RequiredFieldsValidator::create([
            'Anrede',
            'Vorname',
            'Nachname',
            'Branche',
            'Strasse',
            'PLZ',
            'Ort',
            'Bezirk',
            'Telefonnummer',
            'Email',
            'Email2',
        ]);
    }

    /**
     * Runs on "Weiter": stores a newly selected CV in the session's temp folder,
     * then requires one CV.
     */
    public function validateStep(array $data, Form $form): bool
    {
        RegistrationFormFiles::storeSingleUpload((int) $this->SessionID, $this->getCVFileGroup(), 'Lebenslauf');

        if (($data['Email'] ?? '') !== ($data['Email2'] ?? '')) {
            $form->sessionMessage('Die E-Mail-Adressen stimmen nicht überein.', 'bad');
            return false;
        }

        if ($this->getUploadedCV()->count() === 0) {
            $form->sessionMessage('Bitte laden Sie den Kurz-Lebenslauf des Teammitglieds hoch.', 'bad');
            return false;
        }

        return true;
    }

    public function getUploadedCV(): SS_List
    {
        return RegistrationFormFiles::get()->filter([
            'MultiFormSessionID' => (int) $this->SessionID,
            'FileGroup' => $this->getCVFileGroup(),
        ]);
    }

    /**
     * Step data as \TeamMember field values.
     */
    public function getMemberData(): array
    {
        $data = $this->loadData();
        if (!is_array($data)) {
            return [];
        }
        return array_intersect_key($data, array_flip($this->config()->get('member_fields')));
    }

    public function getTitle()
    {
        return 'Teammitglied ' . $this->getMemberIndex();
    }

    public function getContent()
    {
        $controller = Controller::curr();
        if ($controller) {
            return DBField::create_field('HTMLText', $controller->Step2Text);
        }
    }
}
