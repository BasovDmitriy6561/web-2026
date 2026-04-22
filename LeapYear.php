<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <form method="POST" action="">
        <label>Enter the year:</label>
        <input type="number" name="year" min="1" max="30000" required>
        <button type="submit">Check</button>
    </form>

    <?php

    function isLeapYear(int $year): bool
    {
        if ($year % 400 == 0) 
        {
            return true;
        } 
        elseif ($year % 100 == 0) 
        {
            return false;
        } 
        elseif ($year % 4 == 0) 
        {
            return true;
        } 
        else 
        {
            return false;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $year = (int)$_POST['year'];
        if (isLeapYear($year)) 
        {
            echo '<p>YES</p>';
        } 
        else 
        {
            echo '<p>NO</p>';
        }
    }
    ?>
</body>
</html>