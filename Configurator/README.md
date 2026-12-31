# Configurator
   Der Configurator dient dazu die Kameras hinzuzufügen, um die einzelnen Instanzen zu erstellen.

### Inhaltsverzeichnis

- [Configurator](#configurator)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)

## 1. Konfiguration

Kameras, die ihre Daten an den MQTT Server von Symcon senden, werden automatisch aufgelistet. Voraussetzung ist, dass der Konfigurator diesen MQTT Server als Gateway verwendet. Host, Benutzername und Passwort müssen nur eingetragen werden, wenn die Kamera fehlt, zum Beispiel weil ein MQTT Client verwendet wird, oder wenn die Camera Instanz gleich mit Zugangsdaten für den Stream angelegt werden soll.

Automatisch erkannte Kameras übertragen ihre Zugangsdaten nicht. Bei ihnen muss das Passwort für den Stream nach dem Anlegen in der Camera Instanz eingetragen werden.

Wird ein Host erneut hinzugefügt, werden seine Zugangsdaten aktualisiert.

Es ist darauf zu achten, dass das richtige Gateway bei dem Konfigurator hinterlegt ist, ansonsten werden auch die einzelnen Instanzen mit dem falschen Gateway angelegt.

Die folgenden Felder stehen im Bereich "Kamera von Hand hinzufügen".

Feld | Beschreibung
------------ | ----------------
Host (1) | Hier wird die IP-Adresse der hinzuzufügenden Kamera eingetragen
Benutzername (2)      | Hier wird der Benutzername der hinzuzufügenden Kamera eingetragen
Passwort (3)      | Hier wird das Passwort der hinzuzufügenden Kamera eingetragen
Hinzufügen / Ausgewählten Eintrag löschen (4) | Über den Button "Hinzufügen", kann die Kamera dann dem Konfigurator hinzugefügt werden. Über den Button "Ausgewählten Eintrag löschen" kann eine ausgewählte Kamera aus der Liste entfernt werden.

![Cam anlegen](/docs/screenshots/konfigurator_cam_anlegen.png)

Nach dem Anlegen sollte die Kamera in der Liste zu finden sein.

**Beispiel**

![Cam angelegt](/docs/screenshots/konfigurator_cam_angelegt.png)

Nun können die einzelnen Instanzen für die Kamera angelegt werden.

Steht in der Spalte Modell "Kamera nicht erreichbar oder MQTT nicht konfiguriert", können für diese Kamera keine Instanzen angelegt werden. Dann Host, Zugangsdaten und die MQTT Einstellungen der Kamera (Topic Präfix und Client ID) prüfen und den Konfigurator neu öffnen.
