<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div style="border: 3px solid black;">
        <h2> Student Registration Form </h2>
        <form action="/register" method="POST">
            @csrf
        
            <input type="text" name="fname" placeholder=" Enter First Name">
            <input type="text" name="lname" placeholder="Enter Last Name">
            <input type="email" name="email" placeholder="Enter email">
            <input type="number"  name="phone" placeholder="Enter Contact Number">
            <input type="text" name="dateofbirth" placeholder="Enter Date of Birth">
            <input type="text" name="gender" placeholder="Enter Gender">
            <input type="text" name="course" placeholder="Enter Course">
            <input type="text" name="status" placeholder="Enter Status">

            <br><br>

            <button type="submit"> Submit </button>
        </form>

</body>

</html>