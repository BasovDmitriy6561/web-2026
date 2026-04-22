<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <form method="POST" action="">
        <input type="text" name="date" required>
        <button type="submit">Check zodiac sign</button>
    </form>

    <?php
    function getZodiacSign(int $day, int $month, int $year): string
    {
        if (($month == 1 && $day >= 20 && $day <= 31) || ($month == 2 && $day >= 1 && $day <= 18)) 
        {
            return 'Водолей';
        }
        if (($month == 2 && $day >= 19 && $day <= 29) || ($month == 3 && $day >= 1 && $day <= 20)) 
        {
            return 'Рыбы';
        }
        if (($month == 3 && $day >= 21 && $day <= 31) || ($month == 4 && $day >= 1 && $day <= 19)) 
        {
            return 'Овен';
        }
        if (($month == 4 && $day >= 20 && $day <= 30) || ($month == 5 && $day >= 1 && $day <= 20)) 
        {
            return 'Телец';
        }
        if (($month == 5 && $day >= 21 && $day <= 31) || ($month == 6 && $day >= 1 && $day <= 20)) 
        {
            return 'Близнецы';
        }
        if (($month == 6 && $day >= 21 && $day <= 30) || ($month == 7 && $day >= 1 && $day <= 22)) 
        {
            return 'Рак';
        }
        if (($month == 7 && $day >= 23 && $day <= 31) || ($month == 8 && $day >= 1 && $day <= 22)) 
        {
            return 'Лев';
        }
        if (($month == 8 && $day >= 23 && $day <= 31) || ($month == 9 && $day >= 1 && $day <= 22)) 
        {
            return 'Дева';
        }
        if (($month == 9 && $day >= 23 && $day <= 30) || ($month == 10 && $day >= 1 && $day <= 22)) 
        {
            return 'Весы';
        }
        if (($month == 10 && $day >= 23 && $day <= 31) || ($month == 11 && $day >= 1 && $day <= 21)) 
        {
            return 'Скорпион';
        }
        if (($month == 11 && $day >= 22 && $day <= 30) || ($month == 12 && $day >= 1 && $day <= 21)) 
        {
            return 'Стрелец';
        }
        if (($month == 12 && $day >= 22 && $day <= 31) || ($month == 1 && $day >= 1 && $day <= 19)) 
        {
            return 'Козерог';
        }
        
        return 'Не определен';
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
        $date = $_POST['date'];
        $parts = explode('.', $date);
        if (count($parts) == 3) 
        {
            $day = (int)$parts[0];
            $month = (int)$parts[1];
            $year = (int)$parts[2];
            $result = getZodiacSign($day, $month, $year);
            echo '<p>' . $result . '</p>';
        } 
        else 
        {
            echo '<p>Используйте формат ДД.ММ.ГГГГ</p>';
        }
    } 
    ?>
</body>
</html