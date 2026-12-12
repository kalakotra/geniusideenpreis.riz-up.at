<?php

namespace app\RegistrationForm;

use SilverStripe\Control\Controller;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\HeaderField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\Validation\RequiredFieldsValidator;
use SilverStripe\MultiForm\Models\MultiFormStep;
use SilverStripe\ORM\FieldType\DBField;

class RegistrationForm_Step4 extends MultiFormStep {

    use RegistrationStepSequence;

    private static $is_final_step = true;

    /** Progress list group, see RegistrationForm::$step_groups */
    private static $step_group = 'summary';

    public function getFields(): FieldList {

        
        $teamMembersHtml = $this->teamMembersHtml();

        $fields = FieldList::create([
            HeaderField::create('header', 'Ihre RIZ UP GENIUS Geschäftsidee'),
            LiteralField::create('ideeData', $this->ideeDataHtml()),

            HeaderField::create('header', 'Persönliche Daten'),
            LiteralField::create('personalData', $this->personalDataHtml()),
        ]);

        if ($teamMembersHtml) {
            $fields->push(HeaderField::create('header', 'Teammitglieder'));
            $fields->push(LiteralField::create('teamMembers', $teamMembersHtml));
        }

        $fields->merge([

            HeaderField::create('header', 'Dateien'),
            LiteralField::create('uploadedFiles', $this->uploadedFilesHtml()),

            HeaderField::create('header', 'Bestätigung und Datenschutz'),
            CheckboxField::create('AktInfoCheckbox', 'Ja, ich möchte aktuelle Informationen zu den RIZ UP Services erhalten.')->addExtraClass('no-grid'),
            CheckboxField::create('bewertungCheckbox', 'Ich bestätige, dass alle Angaben vollständig und bereit für die Bewertung durch die RIZ UP GENIUS Jury sind. *')->addExtraClass('no-grid'),
            CheckboxField::create('informationenCheckbox', 'Ich bestätige, die folgenden Informationen gelesen und zur Kenntnis genommen zu haben: *')->addExtraClass('no-grid'),
            LiteralField::create('confirmationText', '<strong>Vertraulichkeit:</strong> Alle Daten, die Sie in unser System eingetragen haben, werden selbstverständlich streng vertraulich behandelt. Bei der Registrierung angegebene Kontakt- und Stammdaten werden ausschließlich in der RIZ UP Datenbank gespeichert und nur für die Jurybewertung, Kontaktaufnahme und Information im Rahmen des Wettbewerbs und des RIZ UP verwendet. Unsere Expertinnen und Experten verpflichten sich zur strengsten Geheimhaltung aller Daten, die sie im Rahmen ihrer RIZ UP GENIUS Juryverantwortung erhalten. 
						<br /><br />
						<strong>Auskunftsrecht und Widerruf:</strong> Wir erteilen Ihnen jederzeit Auskunft darüber, welche Daten wir über Sie gespeichert haben. Dazu senden Sie bitte eine E-Mail an genius@riz-up.at. Außerdem können Sie die Nutzung der persönlichen Daten jederzeit mit Wirkung für die Zukunft widerrufen. Dazu ist eine E-Mail an kontakt@riz-up.at zu senden. '),

        ]);

        return $fields;
    }

    public function getValidator()
    {
        return RequiredFieldsValidator::create(array(
            'bewertungCheckbox',
            'informationenCheckbox',
        ));
    }

    public function getFieldValue($field, $step = null) {
        return $this->getValueFromOtherStep($step, $field);
    }

    public function personalDataHtml() {
        $myRegions = RegistrationOptions::regions();

        $personalDataHtml = '<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Anrede
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Anrede', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Titel vorangestellt
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('AkademischerGrad', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Vorname 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Vorname', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Nachname 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Nachname', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Titel nachgestellt
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('AkademischerGradSufix', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Firma
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Firma', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Abteilung
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Abteilung', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Stra&szlig;e, Hausnummer 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Strasse', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />


		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Postleitzahl 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('PLZ', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Ort 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Ort', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Bezirk 
			</div>
			<div class="col-12 col-lg-8">
				' . ($this->getFieldValue('Bezirk', 'app\\RegistrationForm\\RegistrationForm_Step2') ? $myRegions[$this->getFieldValue('Bezirk', 'app\\RegistrationForm\\RegistrationForm_Step2')] : '') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Telefon 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Telefonnummer', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				Website
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Website', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />
		<div class="row align-items-center mb-1">
			<div class="col-12 col-lg-4 font-weight-bold">
				E-Mail 
			</div>
			<div class="col-12 col-lg-8">
				' . $this->getFieldValue('Email', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>
        <hr />

		<div class="row align-items-center mb-1">
			<div class="col-12 font-weight-bold">
				Wie sind Sie auf den RIZ UP GENIUS aufmerksam geworden?
			</div>
			<div class="col-12">
				' . $this->getFieldValue('WettbewerbAufmerksam', 'app\\RegistrationForm\\RegistrationForm_Step2') . '
			</div>
		</div>';

        $step2 = RegistrationForm_Step2::class;
        $rizUpKunde = (string) $this->getFieldValue('RizUpKunde', $step2);
        $rizUpRows = [
            'Sind Sie bereits RIZ UP Kundin / RIZ UP Kunde?' => $rizUpKunde === '1' ? 'Ja' : ($rizUpKunde === '0' ? 'Nein' : ''),
        ];
        if ($rizUpKunde === '1') {
            $rizUpRows['In welchem Bezirk?'] = RegistrationOptions::regionName($this->getFieldValue('RizUpBezirk', $step2));
            $rizUpRows['RIZ UP Beraterin / Berater'] = (string) $this->getFieldValue('RizUpBerater', $step2);
        }
        $personalDataHtml .= "\n<hr />\n" . $this->teamMemberTemplate($rizUpRows);

        return $personalDataHtml;
    }

    public function teamMembersHtml() {
        $memberCount = min(
            (int) $this->getFieldValue('Teammitglieder', RegistrationForm_Step2::class),
            RegistrationForm_TeamMember::MAX_MEMBERS
        );

        $teamMembersHtml = '';
        for ($n = 1; $n <= $memberCount; $n++) {
            $step = RegistrationForm_TeamMember::get()->filter([
                'SessionID' => $this->SessionID,
                'ClassName' => RegistrationForm_TeamMember::class . $n,
            ])->first();
            if (!$step instanceof RegistrationForm_TeamMember) {
                continue;
            }
            $data = $step->getMemberData();
            $cv = $step->getUploadedCV()->first();

            if ($teamMembersHtml) {
                $teamMembersHtml .= '<hr />';
            }
            $teamMembersHtml .= '<h4 ><br />Teammitglied ' . $n . '</h4>';
            $teamMembersHtml .= $this->teamMemberTemplate([
                'Anrede' => $data['Anrede'] ?? '',
                'Titel vorangestellt' => $data['AkademischerGrad'] ?? '',
                'Vorname' => $data['Vorname'] ?? '',
                'Nachname' => $data['Nachname'] ?? '',
                'Titel nachgestellt' => $data['AkademischerGradSufix'] ?? '',
                'Firma' => $data['Firma'] ?? '',
                'Abteilung' => $data['Abteilung'] ?? '',
                'Branche' => $data['Branche'] ?? '',
                'Straße, Hausnummer' => $data['Strasse'] ?? '',
                'Postleitzahl' => $data['PLZ'] ?? '',
                'Ort' => $data['Ort'] ?? '',
                'Bezirk' => RegistrationOptions::regionName($data['Bezirk'] ?? ''),
                'Mobiltelefon' => $data['Telefonnummer'] ?? '',
                'E-Mail' => $data['Email'] ?? '',
                'Webseite' => $data['Website'] ?? '',
                'Kurz-Lebenslauf' => $cv ? $cv->FileName : '',
            ]);
        }

        return $teamMembersHtml;
    }

    /**
     * @param array<string,string> $rows label => value (values are escaped here)
     */
    public function teamMemberTemplate(array $rows): string {
        $html = [];
        foreach ($rows as $label => $value) {
            $html[] = '<div class="row align-items-center mb-1">
                <div class="col-12 col-lg-4 font-weight-bold">
                    ' . htmlspecialchars($label) . '
                </div>
                <div class="col-12 col-lg-8">
                    ' . htmlspecialchars((string) $value) . '
                </div>
            </div>';
        }
        return implode("\n<hr />\n", $html);
    }

    public function ideeDataHtml() {
        $html = '<div class="row align-items-center mb-1">
                <div class="col-12 col-lg-4  font-weight-bold">
                    Titel der Idee 
                </div>
                <div class="col-12 col-lg-8">
                    ' . $this->getFieldValue('IdeenTitle', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                </div>
            </div>
            <hr />
            <div class="row align-items-center mb-1">
                <div class="col-12 col-lg-4 font-weight-bold">
                    Kategorie 
                </div>
                <div class="col-12 col-lg-8">
                    ' . $this->CompetitionCategory() . '
                </div>
            </div>
            <hr />
            <div class="row mb-1">
                <div class="col-12 font-weight-bold">
                    Ideen-Kurz-Beschreibung
                </div>
                <div class="col-12">
                    ' . $this->getFieldValue('KurzBeschreibung', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                </div>
            </div>';

            if ($this->getFieldValue('WarumEinzigartig', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12  font-weight-bold">
                        Warum sollten Kunden bei Ihnen kaufen, was macht Ihre Idee einzigartig?
                    </div>
                    <div class="col-12">
                        ' . $this->getFieldValue('WarumEinzigartig', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                    </div>
                </div>';
            }

            //IdeeGeschuetzt
            if ($value = $this->getFieldValue('IdeeGeschuetzt', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $valueTitle = $value == '1' ? 'Ja' : ($value == '0' ? 'Nein' : 'im Laufen');
                
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 col-lg-4 font-weight-bold">
                        Haben Sie die Idee geschützt?
                    </div>
                    <div class="col-12 col-lg-8">
                        ' . $valueTitle . '
                    </div>
                </div>';

                if ($value == '1') {
                    $html .= '<div class="row mb-1">
                        <div class="col-12 col-lg-4- font-weight-bold">
                            Schutzart
                        </div>
                        <div class="col-12 col-lg-8-">
                            ' . $this->getFieldValue('Schutzart', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                        </div>
                    </div>';
                }
            }

            //IdeeRealisiert
            if ($value = $this->getFieldValue('IdeeRealisiert', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $valueTitle = $value == '1' ? 'Ja' : 'Nein';
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 col-lg-4 font-weight-bold">
                        Haben Sie Ihre Idee bereits umgesetzt/realisiert?
                    </div>
                    <div class="col-12 col-lg-8">
                        ' . $valueTitle . '
                    </div>
                </div>';

                if ($value == '1') {
                    $html .= '<div class="row mb-1">
                        <div class="col-12 font-weight-bold">
                            In welchem Stadium der Entwicklung stehen Sie mit Ihrer Geschäftsidee? Welche Schritte sind noch offen?
                        </div>
                        <div class="col-12 ">
                            ' . $this->getFieldValue('Umsetzungsgrad', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                        </div>
                    </div>';
                }
            }

            //Selbststaendig
            if ($value = $this->getFieldValue('Selbststaendig', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $valueTitle = $value == '1' ? 'Ja' : 'Nein';
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 col-lg-4 font-weight-bold">
                        Sind Sie bereits selbstständig?
                    </div>
                    <div class="col-12 col-lg-8">
                        ' . $valueTitle . '
                    </div>
                </div>';

                if ($value == '1') {
                    $html .= '<div class="row mb-1">
                        <div class="col-12 col-lg-4 font-weight-bold">
                            Seit
                        </div>
                        <div class="col-12 col-lg-8">
                            ' . $this->getFieldValue('SelbststaendigSeit', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                        </div>
                    </div>';
                }
            }

            //Zielgruppen
            if ($value = $this->getFieldValue('Zielgruppen', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 font-weight-bold">
                        Welche Zielgruppen spricht Ihre Geschäftsidee an?
                    </div>
                    <div class="col-12 ">
                        ' . $value . '
                    </div>
                </div>';
            }

            //Einnahmequellen
            if ($value = $this->getFieldValue('Einnahmequellen', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 font-weight-bold">
                        Wie verdienen Sie Geld mit Ihrer Geschäftsidee?
                    </div>
                    <div class="col-12 ">
                        ' . $value . '
                    </div>
                </div>';
            }

            //MarktChancenRisiken
            if ($value = $this->getFieldValue('MarktChancenRisiken', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 font-weight-bold">
                        Welche Chancen und Risiken sehen Sie am (potenziellen) Markt?
                    </div>
                    <div class="col-12 ">
                        ' . $value . '
                    </div>
                </div>';
            }

            // Wachstumsplanung
            if ($value = $this->getFieldValue('Wachstumsplanung', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $valueTitle = $value == '1' ? 'Ja' : 'Nein';
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12 col-lg-4 font-weight-bold">
                        Planen Sie mit dem Geschäftsmodell zu wachsen?
                    </div>
                    <div class="col-12 col-lg-8">
                        ' . $valueTitle . '
                    </div>
                </div>';

                if ($value == '1') {
                    $html .= '<div class="row mb-1">
                        <div class="col-12 col-lg-4- font-weight-bold">
                            Wie soll dieses Wachstum aussehen?
                        </div>
                        <div class="col-12 col-lg-8-">
                            ' . $this->getFieldValue('WachstumsplanungDetails', 'app\\RegistrationForm\\RegistrationForm_Step1') . '
                        </div>
                    </div>';
                }
            }

            //MehrwertFuerNiederoesterreich
            if ($value = $this->getFieldValue('MehrwertFuerNiederoesterreich', 'app\\RegistrationForm\\RegistrationForm_Step1')) {
                $html .= ' <hr /><div class="row mb-1">
                    <div class="col-12  font-weight-bold">
                        Abschließend: Wir suchen innovative, niederösterreichische Geschäftsideen. Was ist der Mehrwert Ihrer Idee für Niederösterreich?
                    </div>
                    <div class="col-12 ">
                        ' . $value . '
                    </div>
                </div>';
            }

            return $html;
    }

    public function CompetitionCategory() {
        $categoryID = $this->getFieldValue('KategoriesID', 'app\\RegistrationForm\\RegistrationForm_Step1');
        return $this->getActiveCompetition()->Kategorie()->filter('ID', $categoryID) ? $this->getActiveCompetition()->Kategorie()->filter('ID', $categoryID)->First()->Title : '';
    }

    public function getAllCompetitions() {
        return \Competition::get();
    }

    public function getActiveCompetition() {
        return $this->getAllCompetitions()->filter(array("Active"=>"1"))->First();
    }

    public function uploadedFilesHtml() {
        $groups = [
            RegistrationFormFiles::GROUP_CV => 'Kurz-Lebenslauf',
            RegistrationFormFiles::GROUP_IDEA => 'Ideen-Beschreibung',
            RegistrationFormFiles::GROUP_WEITERE => 'Weitere Einreichdokumente',
            RegistrationFormFiles::GROUP_URKUNDE => 'Urkunden',
        ];

        $rows = [];
        foreach ($groups as $group => $label) {
            $files = $this->getUploadedFiles()->filter(['FileGroup' => $group]);
            if ($files->count() === 0) {
                continue;
            }
            $links = '';
            foreach ($files as $file) {
                $links .= '<a href="assets/' . htmlspecialchars($file->generatedPath(false)) . '" target="_blank">' . htmlspecialchars((string) $file->FileName) . '</a>'
                    . ($file->Category ? ' (' . htmlspecialchars((string) $file->Category) . ')' : '')
                    . '<br />';
            }
            $rows[] = '<div class="row mb-1">
                <div class="col-12 col-lg-4 font-weight-bold">
                    ' . $label . '
                </div>
                <div class="col-12 col-lg-8">
                    ' . $links . '
                </div>
            </div>';
        }

        $video = (string) $this->getFieldValue('VideoURL', RegistrationForm_Step3::class);
        if ($video !== '') {
            $rows[] = '<div class="row mb-1">
                <div class="col-12 col-lg-4 font-weight-bold">
                    Video
                </div>
                <div class="col-12 col-lg-8">
                    ' . htmlspecialchars($video) . '
                </div>
            </div>';
        }

        return implode('<hr />', $rows);
    }

    public function getUploadedFiles() {
        return RegistrationFormFiles::get()->filter('MultiFormSessionID', $this->getSession()->ID);
    }

    public function getTitle() {
        return '4';
    }

    public function getContent() {
        $controller = Controller::curr();
        if ($controller) {
            return DBField::create_field('HTMLText', $controller->Step4Text);
        }
    }
}