<?php

require_once 'ContactsGateway.php';
require_once 'ValidationException.php';
require_once 'Database.php';
require_once 'vendor/autoload.php';

class ContactsService extends ContactsGateway
{

    private $contactsGateway = null;

    public function __construct()
    {
        $this->contactsGateway = new ContactsGateway();
    }
    //geGontactsPaginated y getTotalConctacts sirven para ver página siguiente y anterior
    public function getContactsPaginated($limit, $offset, $order = null)
    {
        try {
            self::connect();
            $res = $this->contactsGateway->selectPaginated($limit, $offset, $order);
            self::disconnect();
            return $res;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function getTotalContacts()
    {
        try {
            self::connect();
            $res = $this->contactsGateway->countAll();
            self::disconnect();
            return $res;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function getAllContacts($order)
    {
        try {
            self::connect();
            $res = $this->contactsGateway->selectAll($order);
            self::disconnect();
            return $res;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function getContact($id)
    {
        try {
            self::connect();
            $result = $this->contactsGateway->selectById($id);
            self::disconnect();
            return $result;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
        return $this->contactsGateway->selectById($id);
    }

    private function validateContactParams($isbn, $title, $author, $publisher, $pages)
    {
        $errors = array();
        if (!isset($isbn) || empty($isbn)) {
            $errors[] = 'Isbn is required';
        }
        if (!isset($title) || empty($title)) {
            $errors[] = 'Title number is required';
        }
        if (!isset($author) || empty($author)) {
            $errors[] = 'Author publisher is required';
        }
        if (!isset($publisher) || empty($publisher)) {
            $errors[] = 'Publisher field is required';
        }
        if (!isset($pages) || empty($pages)) {
            $errors[] = 'Pages field is required';
        }
        if (empty($errors)) {
            return;
        }
        throw new ValidationException($errors);
    }

    public function createNewContact($isbn, $title, $author, $publisher, $pages)
    {
        try {
            self::connect();
            $this->validateContactParams($isbn, $title, $author, $publisher, $pages);
            $result = $this->contactsGateway->insert($isbn, $title, $author, $publisher, $pages);
            self::disconnect();
            return $result;
        } catch (Exception $e) {
            self::disconnect();
            throw $e;

        }
    }

    public function editContact($isbn, $title, $author, $publisher, $pages, $id)
    {
        try {
            self::connect();
            $result = $this->contactsGateway->edit($isbn, $title, $author, $publisher,$pages, $id);
            self::disconnect();
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function deleteContact($id)
    {
        try {
            self::connect();
            $result = $this->contactsGateway->delete($id);
            self::disconnect();
        } catch (Exception $e) {
            self::disconnect();
            throw $e;
        }
    }

    public function generatePdf($contacts)
    {
        $pdf = new FPDF();
        $pdf->AddPage('L');
        
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(40, 10, 'Listado de Contactos');
        $pdf->Ln(15);

        $pdf->SetFont('Arial', 'B', 10);
        $header = ['ISBN', 'Título', 'Autor', 'Editor', 'Páginas'];

        $columnWidths = [25, 90, 35, 60, 15];

        for ($i = 0; $i < count($header); $i++) {
            $pdf->Cell($columnWidths[$i], 7, mb_convert_encoding($header[$i], 'ISO-8859-1', 'UTF-8'), 1, 0, 'C');
        }
        $pdf->Ln();

        $pdf->SetFont('Arial', '', 10);
        foreach ($contacts as $contact) {
            $pdf->Cell($columnWidths[0], 6, $contact->isbn, 1, 0, 'C');
            $pdf->Cell($columnWidths[1], 6, $contact->title, 1, 0, 'C');
            $pdf->Cell($columnWidths[2], 6, $contact->author, 1, 0, 'C');
            $pdf->Cell($columnWidths[3], 6, $contact->publisher, 1, 0, 'C');
            $pdf->Cell($columnWidths[4], 6, $contact->pages, 1, 0, 'C');
            $pdf->Ln();
        }
        
        $pdf->Output();
        
        exit();
    }
}

?>
