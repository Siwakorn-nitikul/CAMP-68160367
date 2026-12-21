
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WORKSHOP #HTML - FORM</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f4f6f5;
            margin: 0;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        form {
            background-color: white;
            width: 100%;
            max-width: 550px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        h1 {
            color: #036d46;
            font-size: 25px;
            font-weight: 600;
            text-align: center;
            margin-top: 0;
            margin-bottom: 30px;
        }

        label, span {
            font-size: 14px;
            color: #333;
            font-weight: 400;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 11px 13px;
            margin-top: 7px;
            border: 1px solid #dedede;
            border-radius: 8px;
            font-family: 'Prompt', sans-serif;
            font-size: 14px;
            background-color: #fff;
            outline: none;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #036d46;
        }

        textarea {
            resize: vertical;
        }

        input[type="radio"],
        input[type="checkbox"] {
            accent-color: #036d46;
            cursor: pointer;
        }

        .option {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 10px;
            margin-right: 15px;
        }

        .section {
            margin-bottom: 20px;
        }

        button {
            padding: 11px 25px;
            border: none;
            border-radius: 8px;
            font-family: 'Prompt', sans-serif;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        button[type="reset"] {
            background-color: #eeeeee;
            color: #444;
        }

        button[type="submit"] {
            background-color: #036d46;
            color: white;
        }

        button:hover {
            opacity: 0.8;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            form {
                padding: 25px 20px;
            }

            h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <form action="#" method="get">

        <h1>WORKSHOP #HTML - FORM</h1>

        <!-- ชื่อ -->
        <div class="section">
            <label for="fname">ชื่อจริง:</label>
            <input type="text" id="fname" name="fname" placeholder="กรอกชื่อจริง">
        </div>

        <!-- นามสกุล -->
        <div class="section">
            <label for="lname">นามสกุล:</label>
            <input type="text" id="lname" name="lname" placeholder="กรอกนามสกุล">
        </div>

        <!-- วันเดือนปีเกิด -->
        <div class="section">
            <label for="baby">วัน/เดือน/ปีเกิด:</label>
            <input type="date" id="baby" name="baby">
        </div>

        <!-- อายุ -->
        <div class="section">
            <label for="age">อายุ:</label>
            <input type="number" id="age" name="age" placeholder="กรอกอายุ">
        </div>

        <!-- เพศ -->
        <div class="section">
            <span>เพศ:</span><br>

            <label class="option">
                <input type="radio" name="gender" value="male">
                ชาย
            </label>

            <label class="option">
                <input type="radio" name="gender" value="female">
                หญิง
            </label>
        </div>

        <!-- รูปภาพ -->
        <div class="section">
            <label for="photo">รูปภาพ:</label>
            <input type="file" id="photo" name="photo">
        </div>

        <!-- ที่อยู่ -->
        <div class="section">
            <label for="address">ที่อยู่:</label>
            <textarea id="address" name="address" rows="4" placeholder="กรอกที่อยู่"></textarea>
        </div>

        <!-- สีที่ชอบ -->
        <div class="section">
            <label for="color">สีที่ชอบ:</label>
            <select id="color" name="color">
                <option value="red">แดง</option>
                <option value="green">เขียว</option>
                <option value="blue">น้ำเงิน</option>
            </select>
        </div>

        <!-- แนวเพลงที่ชอบ -->
        <div class="section">
            <span>แนวเพลงที่ชอบ:</span><br>

            <label class="option">
                <input type="radio" name="music" value="เพื่อชีวิต">
                เพื่อชีวิต
            </label>

            <label class="option">
                <input type="radio" name="music" value="ลูกทุ่ง">
                ลูกทุ่ง
            </label>

            <label class="option">
                <input type="radio" name="music" value="อื่นๆ">
                อื่นๆ
            </label>
        </div>

        <!-- ยินยอมให้เก็บข้อมูล -->
        <div class="section">
            <label>
                <input type="checkbox" id="consent" name="consent" value="yes">
                <strong>ยินยอมให้เก็บข้อมูล</strong>
            </label>
        </div>

        <!-- ปุ่ม -->
        <div class="buttons">
            <button type="reset">Reset</button>
            <button type="submit">Submit</button>
        </div>

    </form>

</body>
</html>
