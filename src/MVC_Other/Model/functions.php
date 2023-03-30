<?php
/**
 * Page contenant les fonctions - requêtes des autres fonctionnalités du site
 * @version 1.0
 * @author Thomas Sandra <Thomas.Sandra@uphf.fr>
 * @author Delloue Alexandre <alexandre.delloue@uphf.fr>
 * @author Williame Anthony <Anthony.Williame@uphf.fr>
 */
session_cache_expire(1);
session_start(); // commencement de la session
if(session_cache_expire() == 0) {
    session_destroy();
}
//importation de phpMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
error_reporting(0);

require '../phpmailer/includes/PHPMailer.php';
require '../phpmailer/includes/SMTP.php';
require '../phpmailer/includes/Exception.php';