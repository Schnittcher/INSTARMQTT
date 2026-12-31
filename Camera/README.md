# Camera
   Die Camera Instanz dient dazu den Stream der Kamera anzuzeigen.
### Inhaltsverzeichnis

- [Camera](#camera)
    - [Inhaltsverzeichnis](#inhaltsverzeichnis)
  - [1. Konfiguration](#1-konfiguration)

## 1. Konfiguration

Feld | Beschreibung
------------ | ----------------
MQTT Topic Präfix | Wird über den Konfigurator gefüllt.
MQTT CLient ID      | Wird über den Konfigurator gefüllt.
Host      | Wird über den Konfigurator gefüllt und ist notwendig, damit der Stream angezeigt werden kann.
Benutzername | Ist notwendig, damit der Stream angezeigt werden kann. Siehe Hinweis unten.
Passwort | Ist notwendig, damit der Stream angezeigt werden kann. Siehe Hinweis unten.
Auflösung | Hier kann die Auflösung für den Stream geändert werden. Die Bedeutung der Werte kann aus der INSTAR Doku entnommen werden, die sind pro Kamera teilweise  unterschiedlich.
Model | Wird benötigt um das richtig URL Format für den Stream zu ermitteln und wird vom Konfigurator gefüllt.

**Benutzername und Passwort:** Wurde die Kamera im Konfigurator von Hand hinzugefügt, übernimmt er die dort eingetragenen Zugangsdaten. Automatisch erkannte Kameras übertragen ihre Zugangsdaten nicht. Dann steht hier nur der Benutzername "admin" ohne Passwort, und das Passwort muss selbst ergänzt werden. Ohne Passwort bleibt der Stream leer.
