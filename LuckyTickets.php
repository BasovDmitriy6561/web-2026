<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <form method="POST" action="">
        <label>Start number</label>
        <input type="text" name="start" maxlength="6" required>
        <br><br>
        <label>End number:</label>
        <input type="text" name="end" maxlength="6" required>
        <br><br>
        <button type="submit">Find lucky tickets</button>
    </form>

    <?php
    function isLuckyTicket(int $number): bool
    {
        $num1 = (int)($number / 100000);
        $num2 = (int)($number / 10000) % 10;
        $num3 = (int)($number / 1000) % 10;
        $num4 = (int)($number / 100) % 10;
        $num5 = (int)($number / 10) % 10;
        $num6 = $number % 10;
        
        $sumLeft = $num1 + $num2 + $num3;
        $sumRight = $num4 + $num5 + $num6;
        
        if ($sumLeft == $sumRight) 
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
        $start = (int)$_POST['start'];
        $end = (int)$_POST['end'];   
        if ($start >= 100000 && $start <= 999999 && $end >= 100000 && $end <= 999999) 
        {
            if ($start <= $end) 
            {
                for ($i = $start; $i <= $end; $i++) 
                {
                    if (isLuckyTicket($i)) 
                    {
                        echo '<li>' . $i . '</li>';
                    }
                }
            } 
            else 
            {
                echo '<p>Ошибка: Начальный номер должен быть меньше или равен конечному</p>';
            }
        } 
        else 
        {
            echo '<p>Ошибка: Номера должны быть шестизначными</p>';
        }
    } 
    ?>
</body>
</html>