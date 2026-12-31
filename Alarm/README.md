# Alarm
   Die Alarm Instanz dient dazu die Alarme der Kamera in IP-Symcon dazustellen und zu konfigurieren.
### Inhaltsverzeichnis

- [Alarm](#alarm)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)

## 1. Konfiguration

Feld | Beschreibung
------------ | ----------------
MQTT Topic Präfix | Wird über den Konfigurator gefüllt.
MQTT CLient ID      | Wird über den Konfigurator gefüllt.
Variablen      | Unter "Aktiv" wird festgelegt, welche Variablen angelegt werden. Die Liste ist nach Themen gruppiert. Meldet die Kamera eine Funktion nicht, steht das unter "Hinweis" und die Variable wird nicht angelegt.
Werte neu einlesen | Übernimmt die aktuellen Werte der Kamera.
Auf Standard zurücksetzen | Setzt die Auswahl der Variablen auf die Vorgabe zurück.

## 2. Alarme

Variable | Bedeutung
------------ | ----------------
Alarm aktiv | Ist an, solange die Kamera einen Alarm meldet.
Letzter Auslöser | Text mit allen Auslösern des letzten Alarms, zum Beispiel "Tür, PIR Sensor". Für die Bereiche werden die in der Kamera vergebenen Namen verwendet.
Letzter Alarm | Zeitpunkt des letzten Alarms.
Alarm aktivieren | Schaltet die Alarme der Kamera ein oder aus.
Alarm stummschalten | Pausiert alle Alarmaktionen der Kamera für die gewählte Dauer. Danach springt die Variable von selbst auf "Nicht stumm". Wird nur angelegt, wenn die Kamera die Funktion hat.
Auslöser Bereich 1 bis 8 | Der Alarmbereich hat ausgelöst.
Auslöser PIR, Eingang, Audio, Manuell | Der Bewegungsmelder, der Alarmeingang, die Geräuscherkennung oder ein manueller Alarm hat ausgelöst.
Objekt Person, Fahrzeug, Tier | Dieses Objekt wurde erkannt.

Bei neuen Instanzen sind nur die wichtigsten Variablen aktiv: der Zustand des Alarms, der letzte Alarm, die Auslöser der Bereiche 1 bis 4 und das Schalten der Alarme. Alle anderen Variablen können in der Liste aktiviert werden.

Weitere Einstellungen, zum Beispiel Aufnahmen auf SD-Karte, Geräuscherkennung oder Schwellwerte der Objekterkennung, sind in der Liste enthalten und können dort aktiviert werden.

Ältere Kameras melden statt des Schwellwerts der Geräuscherkennung eine Empfindlichkeit. Dafür gibt es die Variable "Geräuscherkennung Empfindlichkeit".

Die Rohwerte "Ausgelöst", "Auslöser gesamt" und "Objekt erkannt" sind bei neuen Instanzen nicht aktiv.
