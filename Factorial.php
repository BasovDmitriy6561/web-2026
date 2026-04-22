<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <form method="POST" action="">
        <input type="number" name="number" required>
        <br><br>
        <button type="submit">Вычислить факториал</button>
    </form>
    
    <?php
    function factorial(int $n): int
    {
        if ($n == 0 || $n == 1) 
        {
            return 1;
        } 
        else 
        {
            return $n * factorial($n - 1);
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $number = (int)$_POST['number'];
        if ($number >= 0 && $number <= 20) 
        {
            $result = factorial($number);
            echo '<p>' . $result . '</p>';
        } 
        else 
        {
            echo '<p>Ошибка: Число должно быть от 0 до 20</p>';
        }
    } 
    ?>
    
</body>
</html>