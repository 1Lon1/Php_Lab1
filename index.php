<?php
// ==================== ДАННЫЕ СТУДЕНТА ====================
$student_surname = "Чуфаров";
$student_name = "Сергей";
$student_patronymic = "Борисович";
$student_group = "241-351";
$lab_number = "1";
$lab_title = "Простейшая программа на PHP";

$page_title = "$student_surname $student_name $student_patronymic, $student_group, ЛР №$lab_number: $lab_title - О нас";

// ==================== Ссылки ====================
$link1 = 'index.php';
$name1 = 'О нас';
$current_page1 = true;

$link2 = 'menu.php';
$name2 = 'Меню';
$current_page2 = false;

$link3 = 'delivery.php';
$name3 = 'Доставка';
$current_page3 = false;

// ==================== ДАННЫЕ ДЛЯ ТАБЛИЦЫ ====================
$dish1 = 'Куриный суп';
$desc1 = 'Лёгкий суп с овощами и лапшой';
$price1 = '150₽';

$dish2 = 'Паста Карбонара';
$desc2 = 'Классическая паста с беконом и сливочным соусом';
$price2 = '280₽';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1 class="logo">Московский Обед</h1>
            <nav>

                <a href="<?php echo $link1; ?>" 
                   <?php if($current_page1) echo 'class="selected_menu"'; ?>>
                   <?php echo $name1; ?>
                </a>
                <!-- Пункт меню 2: Меню → НЕ ВЫДЕЛЕН -->
                <a href="<?php echo $link2; ?>" 
                   <?php if($current_page2) echo 'class="selected_menu"'; ?>>
                   <?php echo $name2; ?>
                </a>
                <!-- Пункт меню 3: Доставка → НЕ ВЫДЕЛЕН -->
                <a href="<?php echo $link3; ?>" 
                   <?php if($current_page3) echo 'class="selected_menu"'; ?>>
                   <?php echo $name3; ?>
                </a>
            </nav>
        </div>
    </header>

    <main>
        <!-- Секция 1: О нас-->
        <section id="about">
            <h2>О нас</h2>
            
            <div class="photo-container">
                <?php
                // ФОТОГРАФИЯ
                if( date('s') % 2 == 0 ) {
                    echo '<img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1160&q=80" alt="Бизнес-ланч" class="dynamic-photo">';
                    echo '<p class="photo-caption">Фото загружено в чётную секунду (' . date('s') . ' сек)</p>';
                } else {
                    echo '<img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=987&q=80" alt="Стейк с овощами" class="dynamic-photo">';
                    echo '<p class="photo-caption">Фото загружено в нечётную секунду (' . date('s') . ' сек)</p>';
                }
                ?>
            </div>
            
            <p><span class="strong">Московский Обед</span> - это сервис быстрой доставки бизнес-ланчей. Мы готовим свежие блюда каждый день с 2010 года. За это время мы доставили более 500 000 обедов в офисы и дома наших клиентов.</p>
            <p>Мы используем только натуральные продукты от местных поставщиков, без ГМО, консервантов и усилителей вкуса. Наша миссия — сделать здоровое питание доступным и удобным для каждого жителя Москвы.</p>
            <p>Каждый день наша команда из 15 поваров готовит более 20 различных блюд. Мы учитываем пожелания клиентов и постоянно обновляем меню. Присоединяйтесь к нам и ощутите вкус настоящей домашней еды!</p>
        </section>

        <!-- Секция 2: Преимущества -->
        <section id="advantages">
            <h2>Наши преимущества</h2>
            <ul class="advantages-list">
                <li>Свежие продукты каждый день</li>
                <li>Быстрая доставка в течение 30 минут</li>
                <li>Бесплатно при заказе от 700₽</li>
                <li>Собственное производство</li>
                <li>Диетическое меню</li>
                <li>Скидки постоянным клиентам</li>
            </ul>
        </section>

        <!-- Секция 3: популярное -->
        <section id="menu-preview">
            <h2>Популярные блюда</h2>
            <table>
                <thead>
                    <tr>
                        <th>Блюдо</th>
                        <th>Описание</th>
                        <th>Цена</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    echo '<tr>';
                    echo '<td>' . $dish1 . '</td>';
                    echo '<td>' . $desc1 . '</td>';
                    echo '<td>' . $price1 . '</td>';
                    echo '</tr>';
                    ?>
                    <tr>
                        <td><?php echo $dish2; ?></td>
                        <td><?php echo $desc2; ?></td>
                        <td><?php echo $price2; ?></td>
                    </tr>
                    <tr>
                        <td>Стейк из лосося</td>
                        <td>Филе лосося на гриле с овощами</td>
                        <td>450₽</td>
                    </tr>
                    <tr>
                        <td>Салат Цезарь</td>
                        <td>Курица, пармезан и хрустящие сухарики</td>
                        <td>220₽</td>
                    </tr>
                </tbody>
            </table>

        </section>
    </main>

    <footer id="contacts">
        <div class="footer-container">
            <div class="footer-contacts">
                <p>Телефон: <a href="tel:+79990001122">+7 (999) 000-11-22</a></p>
                <p>Email: <a href="mailto:info@mosobed.ru">info@mosobed.ru</a></p>
            </div>
            <div class="footer-copyright">
                <p>© 2025 Московский Обед</p>
                <p class="generated-date">Сформировано <?php 
                    date_default_timezone_set('Europe/Moscow');
                    echo date('d.m.Y в H:i:s'); 
                ?></p>
            </div>
        </div>
    </footer>
</body>
</html>