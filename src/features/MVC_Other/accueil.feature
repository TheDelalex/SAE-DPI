Feature: Test de la page d'accueil

    Scenario: Vérification du contenu de la page d'accueil
        Given je suis sur la page d'accueil
        Then je devrais voir "Accueil" comme titre de page
        And je devrais voir un message affichant le nombre de mails non lus si je ne suis pas administrateur
        And je devrais voir un bouton pour accéder à la page de messagerie si je ne suis pas administrateur

    Scenario: Vérification du nombre de messages non lus
        Given je suis sur la page d'accueil
        When je ne suis pas administrateur
        Then je devrais voir s'afficher le nombre de messages non lus.