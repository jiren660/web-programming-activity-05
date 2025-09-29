<?php
require_once "../classes/book.php";
$book = new Book();

// check if an ID is passed in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // get the book details
    $books = $book->viewBook();
    $currentBook = null;
    foreach ($books as $b) {
        if ($b['id'] == $id) {
            $currentBook = $b;
            break;
        }
    }

    if (!$currentBook) {
        echo "Book not found!";
        exit;
    }
} else {
    echo "No book selected!";
    exit;
}

// if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book->title = trim($_POST['title']);
    $book->author = trim($_POST['author']);
    $book->genre = trim($_POST['genre']);
    $book->pubyear = trim($_POST['pubyear']);

    if ($book->updateBook($id)) {
        header("Location: viewbook.php?msg=updated");
        exit;
    } else {
        header("Location: viewbook.php?msg=error");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Edit Book</title>
  <style>
    /* make widths predictable */
    * { box-sizing: border-box; }

    body {
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 30px 16px;
      background: linear-gradient(1deg, #0a1a3bf6, #324578f6);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      width: 95%;
      max-width: 700px;             /* same max width style as viewbook */
      background: #fff;
      border-radius: 8px;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
      padding: 22px;
    }

    h1 {
      font-size: 28px;
      text-align: center;
      margin: 0 0 18px;
      color: #0a1a3b;
    }

    /* form layout */
    form {
      width: 100%;
    }

    .form-group {
      margin-bottom: 14px;
    }

    label {
      display: block;
      font-weight: bold;
      color: #333;
      margin-bottom: 6px;
      font-size: 14px;
    }

    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
      color: #222;
    }

    /* keep button consistent with viewbook */
    button {
      width: 100%;
      padding: 10px 12px;
      border: none;
      background: #0a1a3b;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 700;
      margin-top: 6px;
      transition: transform 0.2s ease, background 0.3s ease;
    }
    button:hover {
      background: #1f3671ff;
      transform: scale(1.02);
    }

    .row { display:flex; gap:12px; flex-wrap:wrap; }
    .col { flex:1; min-width:120px; } /* useful if you later want two-column */

    .back-link {
      display:inline-block;
      margin-top:12px;
      text-decoration: none;
      color: #0a1a3b;
      font-weight: bold;
    }
    .back-link:hover { text-decoration: underline; }

    /* small responsive tweak */
    @media (max-width:420px) {
      h1 { font-size: 22px; }
      .container { padding: 16px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Edit Book</h1>

    <form method="POST" novalidate>
      <div class="form-group">
        <label for="title">Title</label>
        <input id="title" name="title" type="text" value="<?= htmlspecialchars($currentBook['title']) ?>" required>
      </div>

      <div class="form-group">
        <label for="author">Author</label>
        <input id="author" name="author" type="text" value="<?= htmlspecialchars($currentBook['author']) ?>" required>
      </div>

      <div class="form-group">
        <label for="genre">Genre</label>
        <select id="genre" name="genre" required>
          <option value="history" <?= $currentBook['genre']=="history" ? "selected":"" ?>>History</option>
          <option value="science" <?= $currentBook['genre']=="science" ? "selected":"" ?>>Science</option>
          <option value="fiction" <?= $currentBook['genre']=="fiction" ? "selected":"" ?>>Fiction</option>
          <option value="other" <?= $currentBook['genre']=="other" ? "selected":"" ?>>Other</option>
        </select>
      </div>

      <div class="form-group">
        <label for="pubyear">Publication Year</label>
        <input id="pubyear" name="pubyear" type="number" value="<?= htmlspecialchars($currentBook['pubyear']) ?>" required>
      </div>

      <button type="submit">Update Book</button>
    </form>

    <a class="back-link" href="viewbook.php"> < Back to Book List</a>
  </div>
</body>
</html>
