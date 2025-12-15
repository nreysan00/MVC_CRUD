<?php
//require_once $_SERVER['DOCUMENT_ROOT'] . '/model/Autoloader.php';
//require_once ROOT_PATH . '/model/ContactsService.php';
//TODO: Descomentar en UBUNTU
require_once(__DIR__ . '/../model/Autoloader.php');
require_once(__DIR__ . '/../model/ContactsService.php');


class ContactsController
{
    private $contactsService = null;

    public function __construct()
    {
        $this->contactsService = new ContactsService();
    }

    public function redirect($location)
    {
        header('Location: ' . $location);
    }

    public function handleRequest()
    {
        $op = isset($_GET['op']) ? $_GET['op'] : null;

        try {

            if (!$op || $op == 'list') {
                $this->listContacts();
            } elseif ($op == 'new') {
                $this->saveContact();
            } elseif ($op == 'edit') {
                $this->editContact();
            } elseif ($op == 'delete') {
                $this->deleteContact();
            } elseif ($op == 'show') {
                $this->showContact();
            } elseif ($op == 'exportPdf') {
                $this->exportPdf(); 
            }else {
                $this->showError("Page not found", "Page for operation " . $op . " was not found!");
            }
        } catch (Exception $e) {
            $this->showError("Application error", $e->getMessage());
        }
    }

    public function listContacts()
    {
        /*
        Lo que funcionaba antes
        $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : null;
        $contacts = $this->contactsService->getAllContacts($orderby);
        //include ROOT_PATH . '/view/contacts.php';
        include(__DIR__ . '/../view/contacts.php');
        */
        $limit = 10;
        $page = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
        $offset = ($page - 1) * $limit;
        $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : null;
        $contacts = $this->contactsService->getContactsPaginated($limit, $offset, $orderby);
        $totalContacts = $this->contactsService->getTotalContacts(); 
        $totalPages = ceil($totalContacts / $limit);
        include(__DIR__ . '/../view/contacts.php');

    }

    public function saveContact()
    {
        $title = 'Add new contact';

        $isbn = '';
        $bTitle = '';
        $author = '';
        $publisher = '';
        $pages = '';

        $errors = array();

        if (isset($_POST['form-submitted'])) {

            $isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : null;
            $bTitle = isset($_POST['bTitle']) ? trim($_POST['bTitle']) : null;
            $author = isset($_POST['author']) ? trim($_POST['author']) : null;
            $publisher = isset($_POST['publisher']) ? trim($_POST['publisher']) : null;
            $pages = isset($_POST['pages']) ? trim($_POST['pages']) : null;

            try {
                $this->contactsService->createNewContact($isbn, $bTitle, $author, $publisher, $pages);
                $this->redirect('index.php');
                return;
            } catch (ValidationException $e) {
                $errors = $e->getErrors();
            }
        }
        // include 'view/contact-form.php';
        //include ROOT_PATH . '/view/contact-form.php';
        include(__DIR__ . '/../view/contact-form.php');
    }

    public function editContact()
    {
        $title = "Edit Contact";

        $isbn = '';
        $bTitle = '';
        $author = '';
        $publisher = '';
        $pages = '';
        $id = $_GET['id'];

        $errors = array();

        $contact = $this->contactsService->getContact($id);

        if (isset($_POST['form-submitted'])) {

            $isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : null;
            $bTitle = isset($_POST['bTitle']) ? trim($_POST['bTitle']) : null;
            $author = isset($_POST['author']) ? trim($_POST['author']) : null;
            $publisher = isset($_POST['publisher']) ? trim($_POST['publisher']) : null;
            $pages = isset($_POST['pages']) ? trim($_POST['pages']) : null;

            try {
                $this->contactsService->editContact($isbn, $bTitle, $author, $publisher,$pages, $id);
                $this->redirect('index.php');
                return;
            } catch (ValidationException $e) {
                $errors = $e->getErrors();
            }
        }
        // Include in the view of the edit form
        //include ROOT_PATH . 'view/contact-form-edit.php';
        include(__DIR__ . '/../view/contact-form-edit.php');
    }

    public function deleteContact()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            throw new Exception('Internal error');
        }
        $this->contactsService->deleteContact($id);

        $this->redirect('index.php');
    }

    public function showContact()
    {
        $id = isset($_GET['isbn']) ? $_GET['isbn'] : null;

        $errors = array();

        if (!$id) {
            throw new Exception('Internal error');
        }
        $contact = $this->contactsService->getContact($id);

        //include ROOT_PATH . 'view/contact.php';
        include(__DIR__ . '/../view/contact.php');
    }

    public function showError($title, $message)
    {
        //include ROOT_PATH . 'view/error.php';
        include(__DIR__ . '/../view/error.php');
    }

    public function exportPdf()
    {
    $contacts = $this->contactsService->getAllContacts(null); 
    
    $this->contactsService->generatePdf($contacts);
    }
}