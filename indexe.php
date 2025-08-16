<?php
    include './inc/header.php';
?>


<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Competition</title>
    <link rel="stylesheet" href="./styles/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="./styles/styles.css">
</head>
<body>
        <div class="position-relative overflow-hidden p-3 m-md-3 text-center bg-light">
            <div class="col-md-5 p-lg-5 mx-auto">
                <img src="./images/PWN2OWN-Icon-Reverse-3C-large.png" alt="">
                <h1 class="display-4 fw-normal">اربح مع نور</h1>
                <p class="lead fw-normal">باقي علي انتهاء السحب</p>
                <h4 id="countDown"></h4>
                <p class="lead fw-normal">للسحب علي ربح نسخة مجانية من برنامج</p>
            </div>
            <div class="container">
                <h3>للدخول في السحب يرجي اتباع ما يلي:</h3>
                <ul class="list-group list-group-flush bg-light  p-md-5 m-md-3">
                    <li class="bg-light list-group-item">تابع البث المباشر علي صفحتي علي فيسبوك بالتاريخ المذكور اعلاه</li>
                    <li class="bg-light list-group-item">سأقوم ببث مباشر لمده ساعة عبارة عن أسئلة وأجوبة حرة للجميع</li>
                    <li class="bg-light list-group-item">خلال فترة الساعة سيتم فتح صفحة التسجيل هنا حيث ستقوم بتسجيل اسمك و بريدك الالكتروني</li>
                    <li class="bg-light list-group-item">بنهاية البث سيتم أختيار اسم واحد من قاعدة البيانات وبشكل عشوائي</li>
                    <li class="bg-light list-group-item">الرابح سيحصل علي نسخة مجانية من برنامج كامتازيا</li>
                </ul>
            </div> 
        </div>

        
    <div class="container text-center">
    <div class="position-relative text-center">
        <div class="col-md-5 p-lg-5 mx-auto my-5">
            <form action="<?php $_SERVER["PHP_SELF"]?>" method="POST">
                <h3>الرجاء أدخل معلوماتك</h3>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">الاسم الاول</label>
                    <input type="text" class="form-control" name="firstName" value='<?= $firstName?>' id="exampleInputEmail1">
                    <div id="emailHelp" class="form-text error"><?php echo $errors["firstNameError"]; ?></div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">الاسم الاخير</label>
                    <input type="text" class="form-control" name="lastName" value='<?= $lastName?>' id="exampleInputEmail1">
                    <div id="emailHelp" class="form-text error"><?= $errors["lastNameError"] ?></div>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">البريد الألكتروني</label>
                    <input type="text" class="form-control" name="email" value='<?= $email?>' id="exampleInputEmail1">
                    <div id="emailHelp" class="form-text error"><?= $errors["emailError"] . $errors["bad_emailError"] ?></div>
                </div>

                <button type="submit" value="submit" name= "submit" class="btn btn-primary">أرسل البيانات"</button>
            </form>
        </div>
    </div>

    <!-- loader canvas -->
    <div class="loader-con" style="background-color: rgb(72, 47, 47)">
        <div id="loader">
            <canvas id="circularLoader" width="200" height="200"></canvas>
        </div>
    </div>

    <div class="d-grid gap-2 col-6 mx-auto my-5">
        <button id ="winner" type = "button" class="btn btn-primary">اختيار الرابح</button>
    </div>

    <!-- Modal -->
    <div class="modal fade modal-dialog modal-dialog-centered" id="modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">الرابح</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                    <h1 class="display-3 text-center modal-title">
                        <?php echo $users[0]["firstName"] . " " . $users[0]["lastName"];?>
                    </h1>
            </div>
        </div>
    </div>
    </div>


    <script src="./scripts/bootstrap.bundle.min.js"></script>
    <script src="./scripts/loader.js"></script>
    <script src="./scripts/script.js"></script>
</body>
</html>