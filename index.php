<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Register</title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <div class="container">
        <h3>Register</h3>
        
        <form action="" method="post">
            <label>Enter full name:</label>
            <input type="text" name="name">
            
            <label>Age: </label>
            <input type="number" name="age">
            
            <label>Enter full email: </label>
            <input type="text" name="email">
            
            <label>Url (optional): </label>
            <input type="text" name="url">
            
            <input type="submit" name="login" value="Register">
        </form>
        <?php
        if (isset($_POST['login'])) {

            $erros = [];
            $name = filter_input(INPUT_POST, 'name');
            $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
            $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);


            if ($name == false || $name === null) {
                array_push($erros, "Fill the name!");
            } elseif (strlen($name) < 5) {
                array_push($erros, "We accept names with more than 5 characters!");
            }

            if ($age == false || $age === null) {
                array_push($erros, "Fill the age!");
            } elseif ($age < 18 || $age > 110) {
                array_push($erros, "Invalid age!");
            }

            if ($email == false || $email === null) {
                array_push($erros, "Invalid email!");
            }

            if (!empty($_POST['url'])) { 
                $url = filter_input(INPUT_POST, 'url', FILTER_VALIDATE_URL); 
                if ($url == false) {
                    array_push($erros, "Invalid URL");
                }
            }

            if (count($erros) > 0) {
                foreach ($erros as $item) {
                    echo "<p class='invalid'>$item</p>";
                }
            } else {
                echo "<p class='success'>Done! Register successful!</p>";
            }
        }
        ?>
    </div>

</body>
</html>