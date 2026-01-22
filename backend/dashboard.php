<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/dash_styling.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <nav class="dash_design">
        <ul class="dashboard_nav">
            <li><a href="#">ManageLearn</a></li>
            <li><a href="#">Logout</a></li>
        </ul>
    </nav>
    <div class="main_layout"> 
    <aside>
        <ul class="crud">
            <li><a href="view_student.php">view students</a></li>
            <li><a href="add_student.php"> add student</a></li>
            <li><a href="delete_student.php">delete student</a></li>
            <li><a href="update_student.php">update student</a></li>
        </ul>
    </aside>
    <section>
        <div>
            <h1>Admin dashboard</h1>
        </div>
        <div class="form">
            <form action="./add_student.php" method="POST">
                <div class="attribute">
                    <label for="label">First Name</label>
                    <input class="input" type="text" name="Fname">
                </div>
                <div class="attribute">
                    <label for="label">Last Name</label>
                    <input class="input" type="text" name="Lname">
                </div>
                <div class="attribute">
                    <label for="label">Father's Name</label>
                    <input class="input" type="text" name="faname">
                </div>
                <div class="attribute">
                    <label for="label">Mother's Name</label>
                    <input class="input" type="text" name="mname">
                </div>
                <div class="attribute">
                    <label for="label">Date of birth</label>
                    <input class="input" type="text" name="DOB">
                </div>
                <div class="attribute">
                    <label for="label">Address</label>
                    <input class="input" type="text" name="addr">
                </div>
                <div class="attribute">
                    <label for="label">Email</label>
                    <input class="input" type="text" name="email">
                </div>
                <div class="attribute">
                    <label for="label">Class</label>
                    <input class="input" type="text" name="class">
                </div>
                <div class="attribute">
                    <label for="label">Note</label>
                    <input class="input" type="text" name="note">
                </div>
                <div class="attribute">
                    <input type="submit" name="add" value="adds">
                </div>
            </form>
        </div>
    </section>
    </div>
</body>
</html>