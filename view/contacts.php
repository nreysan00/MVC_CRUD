<!DOCTYPE HTML>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title>Contacts</title>
    <style type="text/css">
        table.contacts {
            width: 100%;
        }

        table.contacts thead {
            background-color: #eee;
            text-align: left;

        }

        table.contacts thead th {
            border: solid 1px #fff;
            padding: 3px;
        }

        table.contacts tbody td {
            border: solid 1px #eee;
            padding: 3px;
        }

        a, a:hover, a:active, a:visited {
            color: blue;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<h3>CRUD OOP with MVC</h3>
<div><a href="index.php?op=new">Add new book</a></div>
<br>
<div style="margin-top: 20px;">
    <a href="index.php?action=exportPdf" class="btn btn-primary" target="_blank">
        Descargar Contactos en PDF
    </a>
</div>
<br>
<table class="contacts" border="0" cellpadding="0" cellspacing="0">
    <thead>
    <tr>
        <th><a href="?orderby=isbn">ISBN</a></th>
        <th><a href="?orderby=title">Title</a></th>
        <th><a href="?orderby=author">Author</a></th>
        <th><a href="?orderby=publisher">Publisher</a></th>
        <th><a href="?orderby=pages">Pages</a></th>
        <th>&nbsp</th>
        <th>&nbsp</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($contacts as $contact) : ?>
        <tr>
            <td>
                <a href="index.php?op=show&isbn=<?php echo $contact->id; ?>"><?php echo htmlentities($contact->isbn); ?></a>
            </td>
            <td><?php echo htmlentities($contact->title); ?></td>
            <td><?php echo htmlentities($contact->author); ?></td>
            <td><?php echo htmlentities($contact->publisher); ?></td>
            <td><?php echo htmlentities($contact->pages); ?></td>
            <td><a href="index.php?op=edit&id=<?php echo $contact->id; ?>">edit</a></td>
            <td><a href="index.php?op=delete&id=<?php echo $contact->id; ?>"
                   onclick="return confirm('Are you sure you want to delete?');">delete</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<!--Para poner los enlaces de siguiente -->
<nav aria-label="Navegación de Contactos">
    <ul class="pagination" style="list-style: none; padding: 0;">
        
        <?php 
        $currentOrder = isset($orderby) ? "&orderby=" . urlencode($orderby) : ""; 
        ?>

        <?php if ($page > 1): ?>
            <li style="display: inline; margin-right: 400px;">
                <a href="?page=<?php echo $page - 1; ?><?php echo $currentOrder; ?>">
                    &laquo; Página Anterior
                </a>
            </li>
        <?php endif; ?>

        
        <?php if ($page < $totalPages): ?>
            <li style="display: inline;">
                <a href="?page=<?php echo $page + 1; ?><?php echo $currentOrder; ?>">
                    Página Siguiente &raquo;
                </a>
            </li>
        <?php endif; ?>
        
    </ul>
</nav>  
</body>
</html>