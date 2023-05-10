<?php
require 'MVC_Other/Model/functions.php';

use Behat\MinkExtension\Context\MinkContext;
use Behat\Behat\Tester\Exception\PendingException;

class HomepageTest extends MinkContext
{
    private $db = new PDO('mysql:host=localhost;dbname=sae dpi; charset=utf8', 'root', 'root');
    /**
     * @Given je suis sur la page d'accueil
     */
    public function jeSuisSurLaPageDAccueil()
    {
        $this->visit('/MVC_Other/Controler/accueil.php');
    }

    /**
     * @Then je devrais voir :arg1 comme titre de page
     */
    public function jeDevraisVoirCommeTitreDePage($pageTitle)
    {
        $titleElement = $this->getSession()->getPage()->find('css', 'head title');
        if(!$titleElement) {
            throw new Exception('No title element found in the page');
        }

        $actualTitle = $titleElement->getText();
        if($actualTitle !== $pageTitle) {
            throw new Exception(sprintf('Expected page title "%s", but got "%s"', $pageTitle, $actualTitle));
        }
    }

    /**
     * @Then je devrais voir un message affichant le nombre de mails non lus si je ne suis pas administrateur
     */
    public function jeDevraisVoirUnMessageAffichantLeNombreDeMailsNonLusSiJeNeSuisPasAdministrateur()
    {
        $session = $this->getSession();
        $page = $session->getPage();
        $role = $_SESSION['role'];

        if($role !== 3) {
            $messageElement = $page->find('css', '.inclusion');

            if(!$messageElement) {
                throw new Exception('No message element found in the page');
            }

            $message = $messageElement->getText();

            if(!preg_match('/Vous avez (\d+) nouveaux? messages?/', $message, $matches)) {
                throw new Exception('Invalid message format: ' . $message);
            }

            $nbMailsNonLus = number($this->db);
            if($matches[1] != $nbMailsNonLus) {
                throw new Exception(sprintf('Expected %d unread mails, but got %d', $nbMailsNonLus, $matches[1]));
            }
        }
    }

    /**
     * @Then je devrais voir un bouton pour accéder à la page de messagerie si je ne suis pas administrateur
     */
    public function jeDevraisVoirUnBoutonPourAccederALaPageDeMessagerieSiJeNeSuisPasAdministrateur() {
        $session = $this->getSession();
        $page = $session->getPage();
        $role = $_SESSION['role'];

        if($role !== 3) {
            $buttonElement = $page->findButton('Voir les messages');

            if(!$buttonElement) {
                throw new Exception('No button element found in the page');
            }
        }
    }

    /**
     * @When je ne suis pas administrateur
     */
    public function jeNeSuisPasAdministrateur() {
        $_SESSION['role'] = 2; // Change the role to non-administrator
    }

    /**
     * @Then je devrais voir s'afficher le nombre de message non lus.
     */
    public function jeDevraisVoirSAfficherLeNombreDeMessageNonLus() {
        $session = $this->getSession();
        $page = $session->getPage();
        $nbMailsNonLus = number($this->db);
        $messageElement = $page->find('css', '.inclusion');

        if(!$messageElement) {
            throw new Exception('No message element found in the page');
        }

        $message = $messageElement->getText();

        if(!preg_match('/Vous avez (\d+) nouveaux? messages?/', $message, $matches)) {
            throw new Exception('Invalid message format: ' . $message);
        }

        if($matches[1] != $nbMailsNonLus) {
            throw new Exception(sprintf('Expected %d unread mails, but got %d', $nbMailsNonLus, $matches[1]));
        }
    }
}