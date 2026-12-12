<?php

use app\RegistrationForm\RegistrationOptions;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\File;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\ORM\DataObject;

/**
 * Additional team member of a project (registration form steps TeamMember1..5).
 * Older projects keep their team in the numbered Project columns (Vorname1, ...).
 */
class TeamMember extends DataObject
{
    private static $table_name = 'TeamMember';

    private static $singular_name = 'Teammitglied';

    private static $plural_name = 'Teammitglieder';

    private static $db = [
        'Sort' => 'Int',
        'Anrede' => 'Enum("Frau,Herr,Divers", "Frau")',
        'AkademischerGrad' => 'Varchar(100)',
        'Vorname' => 'Varchar(50)',
        'Nachname' => 'Varchar(100)',
        'AkademischerGradSufix' => 'Varchar(100)',
        'Firma' => 'Varchar(100)',
        'Abteilung' => 'Varchar(100)',
        'Branche' => 'Varchar(150)',
        'Strasse' => 'Varchar(100)',
        'PLZ' => 'Varchar(10)',
        'Ort' => 'Varchar(100)',
        'Bezirk' => 'Varchar(100)',
        'Telefonnummer' => 'Varchar(30)',
        'Email' => 'Varchar(100)',
        'Website' => 'Varchar(250)',
    ];

    private static $has_one = [
        'Project' => Project::class,
        'Lebenslauf' => File::class,
    ];

    private static $owns = [
        'Lebenslauf',
    ];

    private static $cascade_deletes = [
        'Lebenslauf',
    ];

    private static $default_sort = 'Sort ASC, ID ASC';

    private static $summary_fields = [
        'Sort' => 'Nr.',
        'FullName' => 'Name',
        'Email' => 'E-Mail',
        'Telefonnummer' => 'Mobiltelefon',
        'Branche' => 'Branche',
    ];

    private static $field_labels = [
        'AkademischerGrad' => 'Titel vorangestellt',
        'AkademischerGradSufix' => 'Titel nachgestellt',
        'Strasse' => 'Straße, Hausnummer',
        'PLZ' => 'Postleitzahl',
        'Telefonnummer' => 'Mobiltelefon',
        'Email' => 'E-Mail',
        'Website' => 'Webseite',
        'Lebenslauf' => 'Kurz-Lebenslauf',
    ];

    public function getCMSFields(): FieldList
    {
        $fields = parent::getCMSFields();
        $fields->removeByName(['ProjectID', 'Sort']);

        $fields->replaceField(
            'Bezirk',
            DropdownField::create('Bezirk', 'Bezirk', RegistrationOptions::regions())->setEmptyString('Bitte wählen')
        );
        $fields->replaceField(
            'Branche',
            DropdownField::create('Branche', 'Branche', RegistrationOptions::branchen())->setEmptyString('Bitte wählen')
        );
        $fields->replaceField(
            'Lebenslauf',
            UploadField::create('Lebenslauf', 'Kurz-Lebenslauf')->setAllowedExtensions(['pdf', 'doc', 'docx'])
        );

        return $fields;
    }

    public function getFullName(): string
    {
        $name = trim(implode(' ', array_filter([$this->AkademischerGrad, $this->Vorname, $this->Nachname])));
        if ($this->AkademischerGradSufix) {
            $name .= ', ' . $this->AkademischerGradSufix;
        }
        return $name;
    }

    public function getTitle()
    {
        return $this->getFullName() ?: 'Teammitglied ' . $this->Sort;
    }

    public function getBezirkName(): string
    {
        return RegistrationOptions::regionName($this->Bezirk);
    }
}
