<?php

$message = "";
$number = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $number = trim($_POST["number"] ?? "");

    // Check whether the input is a valid integer
    if ($number === "" || filter_var($number, FILTER_VALIDATE_INT) === false) {

        $message = "Please enter a valid whole number.";
    } else {

        $num = (int) $number;
        $isPrime = true;

        // Numbers smaller than 2 are not prime
        if ($num < 2) {

            $isPrime = false;
        } else {

            // Check whether the number is divisible
            for ($i = 2; $i * $i <= $num; $i++) {

                if ($num % $i == 0) {

                    $isPrime = false;
                    break;
                }
            }
        }

        // Display the result
        if ($isPrime) {

            $message = "yes this is prime number";
        } else {

            $message = "no this isn't prime number";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Number Checker</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            text-align: center;
            padding-top: 100px;
        }

        .container {
            background-color: white;
            width: 350px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
        }

        input {
            padding: 10px;
            width: 90%;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        .result {
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Prime Number Checker</h2>

        <form method="POST">

            <input
                type="number"
                name="number"
                placeholder="Enter a number"
                step="1"
                required
                value="<?php echo htmlspecialchars($number); ?>">

            <br>

            <button type="submit">Submit</button>

        </form>

        <p class="result">
            <?php echo htmlspecialchars($message); ?>
        </p>

    </div>

</body>

</html>