# **Portfolio Nathalie Tschanz**

Interaktive Medien 5 an der Fachhochschule Graubünden (HS26)

- **Umsetzung:** Nathalie Tschanz (Einzelarbeit)
- **Website:** https://nathalietschanz.ch/
- **Repository:** https://github.com/trekslash/portfolio.git

## **Kurzbeschreibung des Projekts**

Meine Website funktioniert als mein Portfolio. Auf diesem zeige ich Arbeiten aus den Bereichen Film, Fotografie und Webdesign. Dafür nutzte ich ein eigenes WordPress-Theme,  das auf dem Starter-Theme von Lea aus dem Unterricht aufbaut. Ausserdem habe ich Claude Code genutzt um zu testen, was alles möglich ist und wie ich es sinnvoll einsetzen kann.

Die Startseite beginnt mit meinem Namen, einem grossen Bild und einer Laufschrift «Fotografie • Film • Webdesign», die zu allen Projekten führt. Danach folgen mein Ansatz, eine Auswahl an Projekten und ein Aufruf zur Kontaktaufnahme. Die Gestaltung lebt von grossen Titeln in Clash Display und den zwei Akzentfarben Lime und Violett. Am Computer wird  der Cursor durch ein violetter Punkt ersetzt. Er wird grösser, sobald etwas verlinkt ist. Dies soll dem User helfen zu verstehen, dass etwas klickbar ist.

Auf der Seite «Projekte» lassen sich alle Arbeiten nach Film, Fotografie und Web filtern. Jedes Projekt hat eine eigene Seite mit Challenge, Fokus und Output. Auf «Über mich» lernt man mich spielerisch kennen: In einem Memory mit sechs Karten schaltet jedes gefundene Paar einen Fakt über mich frei. Und im Header wartet eine Bialetti, die beim Darüberfahren «Bialetti näh?» fragt und zum Kontaktformular führt.

## Umsetzung

Grundlage für das Theme war das Starter-Theme aus dem Unterricht. Es trennt Backend und Frontend in zwei Ordner. Als Design Grundlage diente mein Gestaltungsentwurf im Figma. dort legte ich die Struktur, Schrift und Farbe fest. 

- **Projekte** sind ein eigener Inhaltstyp (Custom Post Type) mit Kategorien. Der Projekttyp Fotografie, Video oder Webdesign bestimmt, welche Medienfelder im Backend erscheinen und wie die Projektseite aufgebaut ist.
- **Die Seiten** sind ein Modulbaukasten mit Carbon Fields. Module wie Hero, Ansatz, Übersicht Projekte, Memory, Kompetenzen oder Kontaktformular füge ich im Backend hinzu und fülle sie dort mit Inhalt.
- **Interaktionen** wie Cursor, Bialetti, Projektfilter und Memory sind mit eigenem JavaScript umgesetzt, ohne zusätzliche Bibliothek.
- **Das Kontaktformular** ist in PHP programmiert und verschickt Nachrichten über WordPress. Ein verstecktes Feld hält Spam-Bots ab.
- **Das responsive Verhalten** ist in sieben Breakpoints geregelt, die gesammelt am Ende der CSS-Datei stehen. Dieser Input kam so von Lea und ich fand diesen sehr hilfreich.

## Was sich im Verlauf des Programmierens verändert hat

**Drei Projekttypen statt einer Vorlage:** Zuerst waren alle Projektseiten gleich aufgebaut. Ein Film braucht aber andere Inhalte als eine Fotoserie oder eine Website. Heute zeigt Fotografie eine Masonry-Galerie, Video einen Teaser, das Vimeo-Video und zwei Bilder Behind the Scenes. Webdesign zeigt eine Galerie und einen Button zur Website. Challenge, Fokus und Output sind bei allen gleich geblieben. So soll der Aufwand hinter dem Projekt besser verstanden werden.

**Weiterführende Projekte:** Am Schluss jeder Projektseite wollte ich zuerst auf ein weiteres Projekt verweisen. Danach habe ich entschieden, dass es mindestens zwei sein sollen. Wähle ich keine aus, ergänzt das Theme sie automatisch.

**Die Bialetti:** Im Header stand lange nur der Platzhalter «hier kommt das bialetti». Daraus wurde zuerst eine Zeichnung, dann eine Zeichnung mit Sprechblase und schliesslich ein Link zum Kontaktformular.

**Kontakt auf der Startseite:** Der Aufruf «Let’s go.» hatte zuerst einen dunklen Hintergrund und zeigte meine E-Mail-Adresse. Heute steht er auf Weiss und hat einen Button, der zum Kontaktformular führt. Ich will bewusst die Besuchenden aufs Kontaktformular führen.

**Einstieg bei «Über mich»:** Den Text zum Memory liess ich einmal auffälliger gestalten, mit Lime-Marker und violetter Pille. Das gefiel mir weniger gut als vorher, also habe ich es wieder rückgängig gemacht. Später kam ein Portrait dazu, das ich in mehreren Schritten angepasst habe, bis Grösse und Position stimmten.

## Learnings

**KI braucht Leitplanken:** Die Bialetti im Header sollte beim Hovern eine Sprechblase anzeigen. Im Kopf hatte ich einen JavaScript-Ansatz mit mouseenter. Ich habe Claude aber bewusst einfach mal machen lassen und keine Vorgaben gegeben. Herausgekommen ist eine Sprechblase, die nur über CSS mit :hover eingeblendet wurde. Das sah gut aus, aber die Kanne war kein Link. Ich wollte eine saubere, verlinkbare Lösung, die ich auch bei anderen Objekten anwenden kann. Deshalb habe ich nochmals geschrieben, dass ich die Bialetti mit JavaScript möchte und ein Klick zum Kontaktformular führen soll. Damit hat es sehr gut geklappt. Mein Fazit: KI programmiert einfach etwas, und im besten Fall funktioniert es. Ohne Leitplanken ist der Code aber eventuell nicht strukturiert und dadurch kaum wartbar.

**Je genauer der Prompt, desto besser:** Gut funktioniert haben Prompts, in denen ich die Stelle im Code direkt genannt habe. Ein Beispiel:

Bitte bei <section data-module="overview_projects">

<h2 class="title-white"><?= $data['title'] ?></h2>

gleicher Titel wie bei <h1 class="title"><?= esc_html($title) ?></h1>

So war klar, welches Element gemeint ist und wie es aussehen soll. Beim responsiven Design bin ich gleich vorgegangen: Ich habe die sieben Breakpoints im CSS von Lea übernommen und vorgegeben, dass alle Regeln dort hineingehören.

**Barrierefreiheit steckt im Detail:** Im neuen Code in layout/header.php bin ich auf aria-label gestossen. Das kannte ich bisher nicht. Nach kurzem Googeln habe ich herausgefunden, dass es für Screenreader gedacht ist, also für Programme, die blinden oder sehbehinderten Menschen die Seite vorlesen.

**WordPress trennt Code und Inhalt:** Als ich Texte aus WordPress über Claude Code ändern wollte, ging das nicht. Ich habe mich gefragt, warum das so ist, und kurz recherchiert. Der Code meines Themes liegt im Repository und damit auch lokal bei mir. Die Inhalte, also Seiten, Projekte und die Texte in den Modulen, liegen dagegen in einer MySQL-Datenbank beim Hoster. Claude Code sieht nur die Dateien im Projektordner und kommt deshalb nicht an die Texte heran.

**KI soll nicht völlig freien Zugriff haben:** Theoretisch liesse sich das über eine API lösen. Dafür bräuchte Claude Code aber Zugangsdaten mit Schreibrechten auf die Live-Seite. Das ist aus vier Gründen problematisch:

- **Zugangsdaten:** Logindaten oder ein API-Schlüssel können unbeabsichtigt sichtbar werden, zum Beispiel in einer Konfigurationsdatei im Repo.
- **Änderungen an der Live-Seite:** Ein Fehler wäre sofort für alle sichtbar, ohne dass ich ihn vorher prüfen kann.
- **Datenschutz:** In der Datenbank können auch Personendaten liegen, etwa Benutzerkonten oder Kommentare.
- **Zu viele Rechte:** Nach dem Prinzip der minimalen Rechte sollte ein Tool nur so viel Zugriff bekommen, wie es für die Aufgabe braucht.

**Memory
Auf der Seite «Über mich» wollte ich meine Facts nicht einfach als Liste zeigen. Ein Memory ist verspielter und kreativer.
Programmiert hat es Claude Code. Danach habe ich mir den Aufbau erklären lassen und den Code angeschaut. PHP liefert die Inhalte, JavaScript merkt sich den Spielstand und setzt Klassen, und CSS macht daraus die Bewegung.
Beim Lesen des Codes ist mir besonders aufgefallen:
- set_help_text ist der graue Hilfetext im WordPress-Backend. Damit kann ich den Benutzer:innen erklären, was sie in ein Feld eintragen sollen.
- nl2br wandelt Zeilenumbrüche aus einem Textfeld in <br> um, damit sie auch auf der Website sichtbar sind.
- Mit Carbon Fields erfasst man bis zu drei Paare, je mit Kategorie, Fact und Icon oder Bild. Bleibt alles leer, setzt _about.php Standard-Facts ein.
- memory.php: Eine Schleife gibt jedes Paar zweimal aus, so werden aus 3 Paaren 6 Karten. Beide Karten eines Paars haben dieselbe Nummer in data-pair.
- Die Klasse .is-flipped dreht die Karte mit rotateY(180deg), und backface-visibility: hidden blendet die abgewandte Seite aus (main.css).

Beim nächsten Mal würde ich mich von Anfang an für Bild oder Icon entscheiden. Jetzt unterstützt der Code beides und ist dadurch länger als nötig.
Wenn ich früh entscheide, was ich wirklich brauche, bleibt der Code schlanker und übersichtlicher.

## Schwierigkeiten

**Vom Code zur Live-Seite:** GitHub, GitHub Desktop, PhpStorm, der Server und WordPress müssen zusammenspielen. Ein gemergter Pull Request ist noch nicht online, denn ich muss die geänderten Dateien zuerst holen und per FTP hochladen. Neue Module muss ich danach in WordPress noch auf der Seite einfügen. Einmal waren meine Anpassungen am Cursor auf der Website nicht zu sehen. Seither haben CSS und JavaScript eine Versionsnummer, damit der Browser keine alte Fassung aus dem Zwischenspeicher zeigt.

**Schriften:** Clash Display und Inter waren im CSS zwar genannt, wurden aber nie geladen. Richtig angezeigt wurden sie nur auf Geräten, auf denen sie installiert sind. Inter liegt nun im Theme. Clash Display lade ich separat auf den Server, weil die Schriftdatei aus Lizenzgründen nicht ins öffentliche Repository soll.

**Responsives Design erst am Schluss:** Die Seite war lange vor allem für den Desktop gestaltet, und einzelne Regeln für kleinere Bildschirme waren im CSS verstreut. Am Ende mussten alle Seiten angepasst und die Regeln neu geordnet werden.

## Ressourcen

- Starter-Theme und Anleitungen aus dem IM5-Unterricht von Lea 
- Dokumentation von Carbon Fields
- PhpStorm, GitHub und GitHub Desktop
- Vimeo für die eingebetteten Videos
- Schriften Clash Display (Fontshare) und Inter (SIL Open Font License)

## KI-Einsatz

Die Basis entstand im November 2026: das eingerichtete Starter-Theme, die ersten Module Hero, Ansatz und Übersicht Projekte sowie die erste Projektseite habe ich gemäss dem Turtorial von Lea gemacht. So verstand ich, wie der Aufbau funktioniert und die einzelenen Dateien mit einander verbunden sind. Dies gab mir ein gutes Verständnis für das Projekt und eine Übersicht.

Ab Mitte Dezember habe ich den grössten Teil des Codes von Claude schreiben lassen, verteilt auf 40 Pull Requests. Dazu gehören:

- die Projektseiten nach Typ und die Seite «Projekte» mit Filter
- Cursor, Laufschrift, Memory und die Bialetti mit Sprechblase
- Kontaktformular, Footer und die Vorlage für Impressum und Datenschutz
- das responsive CSS und das Einbinden der Schriften
- Fehlersuche und Korrekturen am Code

Von mir kamen die Ideen, Inhalte, Referenzen und gestalterischen Entscheide. Ich habe Ergebnisse beurteilt, Änderungen verlangt und einzelne Stellen selbst im Code angepasst, zum Beispiel beim Cursor und bei den Abständen. Die Änderungen habe ich auf den Server geladen und die Inhalte in WordPress gepflegt.
