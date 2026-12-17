<!DOCTYPE html>
<html>
<head>
    <title>WORKSHOP#HTML-FORM</title>
    <link rel="stylesheet" href="CSS/myCSS.css"/>
    <style>
        h1 {
            color: rgb(3, 109, 70);
        }

    </style>
</head>

<body>

    <form action="#" method="get">

        <h1>WORKSHOP #HTML - FORM</h1>

        <!-- ชื่อ -->
        <label for="fname">ชื่อจริง:</label>
        <input type="text" id="fname" name="fname">
        <br><br>

        <!-- นามสกุล -->
        <label for="lname">สกุล:</label>
        <input type="text" id="lname" name="lname">
        <br><br>

        <!-- วันเดือนปีเกิด -->
        <label for="baby">วัน/เดือน/ปี:</label>
        <input type="date" id="baby" name="baby">
        <br><br>

        <!-- อายุ -->
        <label for="age">อายุ:</label>
        <input type="number" id="age" name="age">
        <br><br>

        <!-- เพศ -->
        <span>เพศ:</span>
        <input type="radio" id="male" name="gender" value="male">
        <label for="male">ชาย</label>

        <input type="radio" id="female" name="gender" value="female">
        <label for="female">หญิง</label>
        <br><br>

        <!-- รูปภาพ -->
        <label for="photo">รูป:</label>
        <input type="file" id="photo" name="photo">
        <br><br>

        <!-- ที่อยู่ -->
        <label for="address">ที่อยู่:</label>
        <textarea id="address" name="address" rows="4" cols="50"></textarea>
        <br><br>

        <!-- สีที่ชอบ -->
        <label for="color">สีที่ชอบ:</label>
        <select id="color" name="color">
            <option value="red">แดง</option>
            <option value="green">เขียว</option>
            <option value="blue">น้ำเงิน</option>
        </select>
        <br><br>

        <!-- แนวเพลงที่ชอบ -->
        <span>แนวเพลงที่ชอบ:</span>
        <input type="radio" id="music1" name="music" value="เพื่อชีวิต">
        <label for="music1">เพื่อชีวิต</label>

        <input type="radio" id="music2" name="music" value="ลูกทุ่ง">
        <label for="music2">ลูกทุ่ง</label>

        <input type="radio" id="music3" name="music" value="อื่นๆ">
        <label for="music3">อื่นๆ</label>
        <br><br>

        <!-- ยินยอมให้เก็บข้อมูล -->
        <input type="checkbox" id="consent" name="consent" value="yes">
        <label for="consent">
            <strong>ยินยอมให้เก็บข้อมูล</strong>
        </label>
        <br><br>

        <!-- ปุ่ม -->
        <button type="reset">Reset</button>
        <button type="submit">Submit</button>

    </form>

</body>
</html>
