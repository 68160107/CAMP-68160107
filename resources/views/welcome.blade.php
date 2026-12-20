<h1>Workshop #HTML-FORM</h1>
<link rel="stylesheet" href="../../public/asset/mystyle.css">
<style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
    </style>
<table>
    <form>
        <tr>
            <td>
                <label for="username">ชื่อ &emsp; </label>
            </td>
            <td> <input type="text" id="username" name="username"></td>
        </tr>

        <tr>
            <td><label for="pass">สกุล &emsp;</label>
            </td>
            <td><input type="password" id="pass" name="password"></td>
            </td>
        </tr>
        <tr>
            <td> <label for="username">วัน/เดือน/ปีเกิด &emsp;</label></td>
            <td><input type="date"></td>
        </tr>
        <tr>

            <td>
                <label for="age">อายุ &emsp; </label>
            </td>
            <td> <input type="text" id="age" name="aged"></td>
        </tr>
        <td><label for = "gender ">เพศ &emsp; </label></td>
        <td><input type="radio" id="male" name="gendered" value=" male">
            <label for="male">ชาย</label>
            <input type="radio" id="female" name="gendered" value=" female">
            <label for="female">หญิง</label>
        </td>
        </tr>
        <tr>
            <td><label for="myfile">รูป:</label></td>
            <td><input type="file" id="myfile" name="myfile"></td>
        </tr>
        <tr>
            <td><label for="address">ที่อยู่ &emsp; </label></td>
            <td>
                <textarea rows="8" cols="25"></textarea>
            </td>
        </tr>
        <tr>
            <td><label for="colors">สี &emsp; </label></td>
            <td><select id="colors" name="colors">
                    <option value ="red">สีแดง</option>
                    <option value ="red">สีเหลือง</option>
                    <option value ="red">สีเขียว</option>
                    <option value ="red">สีส้ม</option>
                </select></td>
        </tr>
        <tr>
            <td><label for="genre">แนวเพลง &emsp; </label></td>
            <td><input type="radio" id="song1" name="genre"value="song1">
                <label for="song1">เพื่อชีวิต</label>
                <input type="radio" id="song2" name="genre"value="song2">
                <label for="song2">ลูกทุ่ง</label>
                <input type="radio" id="song3" name="genre"value="song3">
                <label for="song3">อื่นๆ</label>
            </td>
        </tr>
        <tr>
            <td><input type="checkbox" id="agree" name="agree" value="agree">

                <label for="agree">ยินยอมให้เก็บข้อมูล</label>
            </td>
        </tr>
        <tr>
            <td><input type="reset" value="Reset"></td>
            <td><input type="submit" value="Submit"></td>
        </tr>
    </form>
</table>
