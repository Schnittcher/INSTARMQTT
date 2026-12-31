# Tasks
   Die Tasks Instanz dient dazu, Schnappschüsse und Aufnahmen zu starten und geplante Aufgaben der Kamera zu schalten.
### Inhaltsverzeichnis

- [Tasks](#tasks)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)
  - [2. Variablen](#2-variablen)

## 1. Konfiguration

Feld | Beschreibung
------------ | ----------------
MQTT Topic Präfix | Wird über den Konfigurator gefüllt.
MQTT Client ID      | Wird über den Konfigurator gefüllt.
Variablen      | Unter "Aktiv" wird festgelegt, welche Variablen angelegt werden. Die Liste ist nach Themen gruppiert. Meldet die Kamera eine Funktion nicht, steht das unter "Hinweis" und die Variable wird nicht angelegt.
Werte neu einlesen | Übernimmt die aktuellen Werte der Kamera.
Auf Standard zurücksetzen | Setzt die Auswahl der Variablen auf die Vorgabe zurück.
Letzten Schnappschuss als Bild anzeigen | Legt unter der Instanz ein Bild an, das immer den letzten Schnappschuss der Kamera zeigt.

## 2. Variablen

Variable | Bedeutung
------------ | ----------------
Schnappschuss erstellen | Die Kamera erstellt ein neues Bild.
Aufnahme starten | Startet eine Aufnahme auf der SD-Karte mit der gewählten Länge.
Aufnahme beenden | Beendet die laufende Aufnahme.
Aufnahmestatus | Zeigt, ob und warum gerade aufgenommen wird.
Geplante Aufnahme | Schaltet die Aufnahmen nach Zeitplan ein oder aus.
Fotoserie auf SD-Karte, auf FTP, per E-Mail | Speichert oder verschickt regelmäßig Bilder. Der Abstand steht unter "Intervall".

Bei älteren Kameras dauert eine Aufnahme mindestens 60 Sekunden. Schnappschüsse und den Aufnahmestatus gibt es dort nicht.

Die Zeitpläne selbst werden in der Weboberfläche der Kamera festgelegt.

Weitere Einstellungen sind in der Liste enthalten und können dort aktiviert werden, zum Beispiel Auflösung und Länge der Aufnahmen oder die geplanten Schnappschüsse.
