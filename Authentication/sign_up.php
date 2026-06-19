<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - PopuTrack</title>

<style>
:root{
    --bg:#0f172a;
    --card:#1e293b;
    --text:#f8fafc;
    --muted:#94a3b8;
    --border:#334155;
    --primary:#38bdf8;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI;
}

body{
    background:var(--bg);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:var(--text);
}

/* CARD */
.sign_form{
    width:100%;
    max-width:460px;
    background:var(--card);
    border:1px solid var(--border);
    padding:35px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,0.5);
    animation:fadeUp .3s ease;
}

/* TITLE */
.sign_form::before{
    content:"Create Account";
    display:block;
    text-align:center;
    font-size:22px;
    font-weight:700;
    margin-bottom:20px;
}

/* LABEL */
label{
    font-size:13px;
    color:var(--muted);
    margin-top:12px;
    display:block;
}

/* INPUTS */
input[type="text"],
input[type="email"],
input[type="password"],
input[type="tel"],
input[type="file"]{
    width:100%;
    padding:12px 14px;
    margin-top:6px;
    margin-bottom:14px;
    border-radius:10px;
    border:1px solid var(--border);
    background:#0b1220;
    color:#fff;
    outline:none;
    transition:.3s;
}

input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px rgba(56,189,248,0.15);
}

/* RADIO */
.radio-group{
    display:flex;
    gap:15px;
    margin:8px 0 14px;
    color:var(--muted);
    font-size:14px;
}

/* BUTTON */
input[type="submit"]{
    width:100%;
    padding:13px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,var(--primary),#0ea5e9);
    color:#001018;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    margin-top:10px;
}

input[type="submit"]:hover{
    transform:translateY(-2px);
}

@keyframes fadeUp{
    from{opacity:0; transform:translateY(10px);}
    to{opacity:1; transform:translateY(0);}
}

/* MOBILE */
@media(max-width:600px){
    .sign_form{
        margin:20px;
        padding:25px;
    }
}
</style>

</head>

<body>

<div class="sign_form">

<form action="../Modules/query.php" method="post" enctype="multipart/form-data">

    <label>User Name</label>
    <input type="text" name="u_name" placeholder="Enter your name" required>

    <label>Email</label>
    <input type="email" name="email" placeholder="name@company.com" required>

    <label>Password</label>
    <input type="password" name="pwd" placeholder="********" required>

    <label>Phone Number</label>
    <input type="tel" name="p_num" placeholder="+92xxxxxxxxxx" required>

    <label>Profile Image</label>
    <input type="file" name="img" required>

    <label>Role</label>
    <div class="radio-group">
        <label><input type="radio" name="role" value="user" required> User</label>
        <label><input type="radio" name="role" value="admin"> Admin</label>
    </div>

    <label>Status</label>
    <div class="radio-group">
        <label><input type="radio" name="status" value="active" required> Active</label>
        <label><input type="radio" name="status" value="inactive"> Inactive</label>
    </div>

    <input type="submit" name="sign_up" value="Create Account">

</form>

</div>

</body>
</html>