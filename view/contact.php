<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title><?php echo $contact->title; ?></title>
</head>
<body>
<h1><?php echo $contact->title; ?></h1>
<div>
    <span class="label">Title:</span>
    <?php echo $contact->title; ?>
</div>
<div>
    <span class="label">Author:</span>
    <?php echo $contact->author; ?>
</div>
<div>
    <span class="label">Publisher:</span>
    <?php echo $contact->publisher; ?>
</div>
<div>
    <span class="label">Pages:</span>
    <?php echo $contact->pages; ?>
</div>
<a href="index.php">Go Back</>
</body>
</html>
