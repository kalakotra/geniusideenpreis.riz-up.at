<?php

namespace app\RegistrationForm;

/**
 * Option lists shared by the registration steps, the summary and TeamMember.
 */
class RegistrationOptions
{
    /** Bezirk key => name (keys are stored in Project.Bezirk / TeamMember.Bezirk) */
    public static function regions(): array
    {
        return [
            0=>'Kein NÖ-Bezirk',
            1=>'Amstetten',
            2=>'Baden',
            3=>'Bruck/Leitha',
            4=>'Gänserndorf',
            5=>'Gmünd',
            6=>'Hollabrunn',
            7=>'Horn',
            8=>'Korneuburg',
            9=>'Krems',
            27=>'Krems Land',
            10=>'Lilienfeld',
            11=>'Melk',
            12=>'Mistelbach',
            13=>'Mödling',
            14=>'Neunkirchen',
            15=>'Scheibbs',
            16=>'St. Pölten',
            17=>'St. Pölten Land',
            18=>'Tulln',
            19=>'Waidhofen/Thaya',
            20=>'Waidhofen/Ybbs',
            //'Wien Umgebung Nord',
            //'Wien Umgebung Süd',
            //'Wien Umgebung West',
            24=>'Wiener Neustadt',
            25=>'Wiener Neustadt Land',
            26=>'Zwettl'
        ];
    }

    public static function regionName($key): string
    {
        $regions = self::regions();
        return ($key !== null && $key !== '' && isset($regions[$key])) ? $regions[$key] : '';
    }

    /** Branche value => label (value is stored as text) */
    public static function branchen(): array
    {
        return [
            'Abfall, Recycling, Dienstleistung und Handel' => 'Abfall, Recycling, Dienstleistung und Handel',
            'Architekten, Zivilingenieure, techn. Büros' => 'Architekten, Zivilingenieure, techn. Büros',
            'Ärzte' => 'Ärzte',
            'Augenoptiker' => 'Augenoptiker',
            'Bauen, Wohnen' => 'Bauen, Wohnen',
            'Beförderungsbetriebe (Bus, Bahn, Flug, Güter)' => 'Beförderungsbetriebe (Bus, Bahn, Flug, Güter)',
            'Bestattung' => 'Bestattung',
            'Buch- und Medienwirtschaft' => 'Buch- und Medienwirtschaft',
            'Elektrik/Mechatronik' => 'Elektrik/Mechatronik',
            'Energieproduktion und -handel' => 'Energieproduktion und -handel',
            'Erzeugung von Produkten aus Metall, Glas, Kunststoff, Papier, Stein, Keramik' => 'Erzeugung von Produkten aus Metall, Glas, Kunststoff, Papier, Stein, Keramik',
            'Fahrzeuge (Produktion, Handel und Dienstleistung)' => 'Fahrzeuge (Produktion, Handel und Dienstleistung)',
            'Film, Foto, Musik (Tonstudios, Influencer)' => 'Film, Foto, Musik (Tonstudios, Influencer)',
            'Finanzwesen, Immobilien, Versicherung' => 'Finanzwesen, Immobilien, Versicherung',
            'Freizeitwirtschaft' => 'Freizeitwirtschaft',
            'gew. Dienstleister - sonstige' => 'gew. Dienstleister - sonstige',
            'Gesundheitswesen (NeuSe)' => 'Gesundheitswesen (NeuSe)',
            'Grünraum Dienstleister' => 'Grünraum Dienstleister',
            'Handel mit Arzneimitteln, Parfüm- und Drogeriewaren, Farben' => 'Handel mit Arzneimitteln, Parfüm- und Drogeriewaren, Farben',
            'Handel mit Bau- und Einrichtungsmaterialien, Geräten und Maschinen' => 'Handel mit Bau- und Einrichtungsmaterialien, Geräten und Maschinen',
            'Informationstechnologen' => 'Informationstechnologen',
            'Kunst Kultur Kunsthandwerk' => 'Kunst Kultur Kunsthandwerk',
            'Land- und Forstwirtschaft' => 'Land- und Forstwirtschaft',
            'Lebensmittel- und Genussmittelproduktion und -handel' => 'Lebensmittel- und Genussmittelproduktion und -handel',
            'Marketing, PR, Social Media, Events' => 'Marketing, PR, Social Media, Events',
            'Metall, Glas, Kunststoff (Erzeugung)' => 'Metall, Glas, Kunststoff (Erzeugung)',
            'öffentliche Verwaltung' => 'öffentliche Verwaltung',
            'Online- und Versandhandel' => 'Online- und Versandhandel',
            'personenbezogene Dienstleistungen' => 'personenbezogene Dienstleistungen',
            'Rechtsanwälte Notare' => 'Rechtsanwälte Notare',
            'Reinigung und chem. Gewerbe (Produktion, Reinigung, Handel mit Chemikalien)' => 'Reinigung und chem. Gewerbe (Produktion, Reinigung, Handel mit Chemikalien)',
            'sonstige Dienstleistungen' => 'sonstige Dienstleistungen',
            'sonstiger Handel' => 'sonstiger Handel',
            'Spiel- und Sportwaren' => 'Spiel- und Sportwaren',
            'Telekommunikation und Dienstleistungen (Call Center)' => 'Telekommunikation und Dienstleistungen (Call Center)',
            'Textil, Leder (Produktion, Handel, Dienstleistung)' => 'Textil, Leder (Produktion, Handel, Dienstleistung)',
            'Tierärzte' => 'Tierärzte',
            'Tiere (Leistungen, Handel)' => 'Tiere (Leistungen, Handel)',
            'Tourismus und Gastronomie' => 'Tourismus und Gastronomie',
            'Trainer, Vortragende, Wissensvermittler' => 'Trainer, Vortragende, Wissensvermittler',
            'Unternehmensberatung' => 'Unternehmensberatung',
            'Wirtschaftstreuhänder, Steuerberater, Buchhalter' => 'Wirtschaftstreuhänder, Steuerberater, Buchhalter',
        ];
    }

    /** Dokumentart of "Weitere Einreichdokumente" (value is stored as text) */
    public static function dokumentarten(): array
    {
        return [
            'Bild' => 'Bild',
            'Businessplan / Konzept' => 'Businessplan / Konzept',
            'Finanzplan / Kalkulation' => 'Finanzplan / Kalkulation',
            'Letter of intent (LOI)' => 'Letter of intent (LOI)',
            'Pitchdeck' => 'Pitchdeck',
            'Technische Beschreibung' => 'Technische Beschreibung',
            'Visualisierung (Skizze, Entwurf, 3D-Modell, Rendering)' => 'Visualisierung (Skizze, Entwurf, 3D-Modell, Rendering)',
            'Zusammenfassung / Onepager' => 'Zusammenfassung / Onepager',
            'Sonstiges Dokument' => 'Sonstiges Dokument',
        ];
    }

    /** Dokumentart of "Urkunden" (value is stored as text) */
    public static function urkundenarten(): array
    {
        return [
            'Patentanmeldung / -urkunde' => 'Patentanmeldung / -urkunde',
            'Gebrauchsmusteranmeldung / -urkunde' => 'Gebrauchsmusteranmeldung / -urkunde',
            'Markenanmeldung / -urkunde' => 'Markenanmeldung / -urkunde',
            'Designanmeldung / -urkunde' => 'Designanmeldung / -urkunde',
            'Sonstiges Dokument' => 'Sonstiges Dokument',
        ];
    }

    /** Bezirk of an existing RIZ UP customer: NÖ districts without "Kein NÖ-Bezirk" */
    public static function rizUpRegions(): array
    {
        $regions = self::regions();
        unset($regions[0]);
        return $regions;
    }

    /** RIZ UP Beraterin / Berater (value is stored as text) */
    public static function rizUpBerater(): array
    {
        return [
            'Baumgartner Philipp' => 'Baumgartner Philipp',
            'Brechelmacher Claudia' => 'Brechelmacher Claudia',
            'Dubsek Peter' => 'Dubsek Peter',
            'Fertl Joachim' => 'Fertl Joachim',
            'Gerl Robin' => 'Gerl Robin',
            'Hahn Peter' => 'Hahn Peter',
            'Haubenberger Gottfried' => 'Haubenberger Gottfried',
            'Herz Doris' => 'Herz Doris',
            'Lackner-Schatek Doris' => 'Lackner-Schatek Doris',
            'Leeb Wolfgang' => 'Leeb Wolfgang',
            'Pfaffel Peter' => 'Pfaffel Peter',
            'Scheuchl-Düller Heinrich Martin' => 'Scheuchl-Düller Heinrich Martin',
            'Sulzer Markus' => 'Sulzer Markus',
            'Supper Gerhard' => 'Supper Gerhard',
            'Wiesinger Leo' => 'Wiesinger Leo',
            'Zoubek-Schleinzer Karin' => 'Zoubek-Schleinzer Karin',
            'Name nicht bekannt' => 'Name nicht bekannt',
            'Nicht in der Liste' => 'Nicht in der Liste',
        ];
    }
}
