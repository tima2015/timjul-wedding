<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Приглашение</title>
    <link rel="stylesheet" type="text/css" href="../css/base-form.css">
    <script src="../js/base-form.js" defer></script>
</head>
<body>
    <div class="helper">
        <img src="../assets/support-character.png"/>
        <div>
            <p>Message</p>
        </div>
    </div>
    <div class="form-window">
        <div class="form-window-title">
            <h1>Приглашение на нашу свадьбу</h1>
            <button disabled>
                <svg viewBox="0 0 10 10" width="10" height="10" aria-hidden="true">
                    <path d="M2 6.5 H8" stroke="currentColor" stroke-width="1.4" stroke-linecap="square"/>
                </svg>
            </button>
            <button disabled>
                <svg viewBox="0 0 10 10" width="10" height="10" aria-hidden="true">
                    <rect x="1.75" y="1.75" width="6.5" height="6.5" fill="none" stroke="currentColor" stroke-width="1.2"/>
                    <path d="M1.75 3.5 H8.25" stroke="currentColor" stroke-width="1.1"/>
                </svg>
            </button>
            <button class="form-window-title-close-btn">
                <svg viewBox="0 0 10 10" width="10" height="10" aria-hidden="true">
                    <path d="M1 1 L9 9 M9 1 L1 9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <form>
            <div id="screen-0">
                <div>
                    <h2>Информация о госте</h2>
                </div>
                <div>
                    <div>
                        <label for="first-name-input">Имя</label>
                        <input type="text" id="first-name-input" required/>
                    </div>
                    <div>
                        <label for="last-name-input">Фамилия</label>
                        <input type="text" id="last-name-input" required>
                    </div>
                    <div>
                        <label for="phone-input">Номер телефона</label>
                        <input type="tel" id="phone-input" required>
                    </div>
                </div>
                <div>
                    <button id="cancel-btn" type="button">Отмена</button>
                    <button id="next-btn-0" type="button" disabled>Далее</button>
                </div>
            </div>
            <div id="screen-1" hidden="hidden">
                <div>
                    <h2>Информация о празднике</h2>
                </div>
                <div class="description-box">
                    <div class="description-card">
                        <h3>ЗАГС</h3>
                        <img src="../assets/logo-registry-office.png" class="logo-img"/>
                        <span>Адрес</span>
                        <span>Описание</span>
                    </div>
                    <div class="description-card">
                        <h3>Банкет</h3>
                        <img src="../assets/logo-feast.png" class="logo-img"/>
                        <span>Адрес</span>
                        <span>Описание</span>
                    </div>
                </div>
                <div>
                    <span>Сможете ли вы присутствовать?</span>
                    <label>Да<input type="radio" name="attend" value="true" required></label>
                    <label>Нет<input type="radio" name="attend" value="false" required></label>
                </div>
                <div>
                    <button id="prev-btn-0" type="button">Назад</button>
                    <button id="submit-btn" type="button" disabled>Готово</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>