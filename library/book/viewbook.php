<?php
require_once "../classes/book.php";
$bookObj = new Book();

// default values
$keyword = "";
$genre = "";
$msg = ""; // message holder

// kung search button pinindot
if (isset($_GET['btnSearch'])) {
    $keyword = isset($_GET['search']) ? $_GET['search'] : "";
}

// kung genre button pinindot
if (isset($_GET['btnGenre'])) {
    $genre = isset($_GET['genre']) ? $_GET['genre'] : "";
}

// kung delete button pinindot
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($bookObj->deleteBook($id)) {
        // redirect with success flag
        header("Location: viewbook.php?msg=deleted");
        exit;
    } else {
        header("Location: viewbook.php?msg=error");
        exit;
    }
}

// check kung may message sa URL
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == "deleted") {
        $msg = "Book deleted successfully!";
    } elseif ($_GET['msg'] == "error") {
        $msg = "Failed to delete book.";
    }
}

// kuha ng books gamit yung function
$books = $bookObj->viewBook($keyword, $genre);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Books</title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(1deg, #0a1a3bf6, #324578f6);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      width: 90%;
      max-width: 1000px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }

    h1 {
      font-size: 40px;
      text-align: center;
      margin-bottom: 5px;
      color: #0a1a3b;
    }

    form {
      margin-bottom: 15px;
      display: flex;
      gap: 10px;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
    }

    input[type="search"], select {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      max-width: 250px;
    }

    input[type="submit"] {
      padding: 8px 15px;
      border: none;
      background: #0a1a3b;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.3s ease;
      transform: scale(1.0);
    }

    input[type="submit"]:hover {
      background: #1f3671ff;
      transform: scale(1.05);
    }

    .btnAdd {
      text-align: right;
      margin-bottom: 15px;
    }

    .btnAdd a {
      display: inline-block;
      background: #0a1a3b;
      color: white;
      text-decoration: none;
      padding: 8px 15px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: bold;
      transition: transform 0.3s ease, background 0.3s ease;
    }

    .btnAdd a:hover {
      background: #1f3671ff;
      transform: scale(1.08); 
    }

    .message {
      text-align: center;
      font-weight: bold;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
      opacity: 1;
      transition: opacity 1s ease-out;
    }

    .success { background: #e0f7e9; color: #2e7d32; }
    .error { background: #fdecea; color: #c62828; }

    table {
      width: 100%;
      border-collapse: collapse;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.05);
    }

    th {
      background: #0a1a3b;
      color: #fff;
      padding: 14px 16px;
      font-size: 15px;
      text-align: left;
    }

    td {
      padding: 14px 16px;
      font-size: 14px;
      color: #333;
      border-bottom: 1px solid #eee;
    }

    tr:nth-child(even) {
      background: #f1f5fd;
    }

    tr:nth-child(odd) {
      background: #ffffff;
    }

    .pill {
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: bold;
      display: inline-block;
    }

    .history { background: #e0f7fa; color: #00796b; }
    .science { background: #e8f5e9; color: #2e7d32; }
    .fiction { background: #fff3e0; color: #e65100; }
    .default { background: #eceff1; color: #37474f; }

    .actions a {
      text-decoration: none;
      padding: 6px 10px;
      border-radius: 5px;
      font-size: 13px;
      margin-right: 5px;
      transition: 0.2s;
    }
    .edit { background: #1976d2; color: #fff; }
    .edit:hover { background: #1565c0; }
    .delete { background: #d32f2f; color: #fff; }
    .delete:hover { background: #b71c1c; }
  </style>
</head>
<body>
  <div class="container">

    <?php if ($msg): ?>
      <p class="message <?= ($_GET['msg']=="deleted") ? 'success' : 'error' ?>" id="flashMsg">
        <?= $msg ?>
      </p>
    <?php endif; ?>

    <h1>List of Books</h1>

    <form action="" method="get">
      <!-- search bar -->
      <input type="search" name="search" id="search" placeholder="Search title..." value="<?= htmlspecialchars($keyword) ?>">
      <input type="submit" name="btnSearch" value="Search">

      <!-- genre filter -->
      <select name="genre" id="genre">
        <option value="">All</option>
        <option value="history" <?= $genre=="history" ? "selected" : "" ?>>History</option>
        <option value="science" <?= $genre=="science" ? "selected" : "" ?>>Science</option>
        <option value="fiction" <?= $genre=="fiction" ? "selected" : "" ?>>Fiction</option>
      </select>
      <input type="submit" name="btnGenre" value="Filter">
    </form>

    <div class="btnAdd">
      <a href="addbook.php">+ Add Book</a>
    </div>

    <table>
      <tr>
        <th>No.</th>
        <th>Book Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Publication Year</th>
        <th>Action</th>
      </tr>

      <?php 
      $no = 1;
      if ($books) {
        foreach($books as $book) { 
          $genreClass = strtolower($book["genre"]);
          if(!in_array($genreClass, ["history","science","fiction"])) {
            $genreClass = "default";
          }
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($book["title"]) ?></td>
          <td><?= htmlspecialchars($book["author"]) ?></td>
          <td><span class="pill <?= $genreClass ?>"><?= htmlspecialchars($book["genre"]) ?></span></td>
          <td><?= htmlspecialchars($book["pubyear"]) ?></td>
          <td class="actions">
            <a class="edit" href="editbook.php?id=<?= $book['id'] ?>">Edit</a>
            <a class="delete" href="viewbook.php?delete=<?= $book['id'] ?>" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
          </td>
        </tr>
      <?php 
        }
      } else { 
      ?>
        <tr>
          <td colspan="6" style="text-align:center;">No books found</td>
        </tr>
      <?php } ?>
    </table>
  </div>

  <script>
  
    const flashMsg = document.getElementById("flashMsg");
    if (flashMsg) {
      setTimeout(() => {
        flashMsg.style.opacity = "0";
      }, 3000);
    }
  </script>
</body>
</html>
