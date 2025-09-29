<?php
require_once "../classes/book.php";
$bookObj = new Book();

$book = ["title"=>"", "author"=>"", "genre"=>"", "pubyear"=>""];
$errors = ["title"=>"", "author"=>"", "genre"=>"", "pubyear"=>"", "duplicate"=>""];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["pubyear"] = trim(htmlspecialchars($_POST["pubyear"]));

    // basic validation
    
    if(empty($book["title"])){
        $errors["title"] = "Book Title is required";
    } elseif(strlen($book["title"]) < 2){
        $errors["title"] = "Book Title must be at least 2 characters";
    }

    if(empty($book["author"])){
        $errors["author"] = "Please enter author's name";
    } elseif(strlen($book["author"]) < 3){
        $errors["author"] = "Author name must be at least 3 characters";
    }

    if(empty($book["genre"])){
        $errors["genre"] = "Please select a Genre";
    }

    if(empty($book["pubyear"])){
        $errors["pubyear"] = "Publication Year is required";
    } elseif(!preg_match("/^[0-9]{4}$/", $book["pubyear"])){
        $errors["pubyear"] = "Publication Year must be a 4-digit number";
    } elseif($book["pubyear"] > date("Y")){
        $errors["pubyear"] = "Publication Year must not be in the future";
    }

    // duplicate validation
    if(empty(array_filter($errors))){
        if($bookObj->isBookExist($book["title"], $book["author"], $book["genre"], $book["pubyear"])){
            $errors["duplicate"] = "This book already exists in the library!";
        }
    }

    // save if no errors
    if(empty(array_filter($errors))){
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->pubyear = $book["pubyear"];

        if($bookObj->addBook()){
            header("Location: viewbook.php");
            exit;
        } else {
            echo "Failed to save book.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0; padding: 0;
            background: linear-gradient(135deg, #0a1a3bf6, #324578f6);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
            width: 400px;
        }
        h1 {
            text-align: center;
            margin-bottom: 10px;
            color: #0a1a3b;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
            color: #333;
        }
        span { color: red; }
        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .error {
            color: red;
            font-size: 13px;
            margin: 2px 0 10px 0;
        }
        .duplicate {
            color: orange;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #0a1a3b;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            transition: transform 0.3s ease, background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #1f3671;
            transform: scale(1.05);
        }
        .note {
            font-size: 13px;
            color: #555;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Add Book</h1>

        <?php if(!empty($errors["duplicate"])): ?>
            <p class="duplicate"><?= $errors["duplicate"]; ?></p>
        <?php endif; ?>

        <form action="" method="post">
            <label>Fields with <span>*</span> are required</label>

            <label for="title">Book Name <span>*</span></label>
            <input type="text" name="title" id="title" value="<?= $book["title"]; ?>">
            <p class="error"><?= $errors["title"]; ?></p>

            <label for="author">Book Author <span>*</span></label>
            <input type="text" name="author" id="author" value="<?= $book["author"]; ?>">
            <p class="error"><?= $errors["author"]; ?></p>

            <label for="genre">Book Genre <span>*</span></label>
            <select name="genre" id="genre">
                <option value="">--Select Category--</option>
                <option value="history" <?= ($book["genre"] =="history")? "selected":"" ?>>History</option>
                <option value="science" <?= ($book["genre"] =="science")? "selected":"" ?>>Science</option>
                <option value="fiction" <?= ($book["genre"] =="fiction")? "selected":"" ?>>Fiction</option>
            </select>
            <p class="error"><?= $errors["genre"]; ?></p>

            <label for="pubyear">Publication Year <span>*</span></label>
            <input type="text" name="pubyear" id="pubyear" value="<?= $book["pubyear"]; ?>">
            <p class="error"><?= $errors["pubyear"]; ?></p>

            <input type="submit" value="Save Book">
        </form>
    </div>
</body>
</html>
