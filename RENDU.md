# Sécurisation de l'application "Bibliothèque"

## Authentification 48h

La durée de vie de la session est définie dans le fichier 'config/packages/framework.yaml' :

 session:
        handler_id: null
        cookie_secure: auto
        cookie_samesite: lax
        cookie_lifetime: 172800
        gc_maxlifetime: 172800