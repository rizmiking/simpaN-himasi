<style>

body{

    margin:0;
    background:#f5f7fb;
    font-family:'Segoe UI',sans-serif;

}

.wrapper{

    display:flex;

}

.sidebar{

    width:260px;
    min-height:100vh;
    background:#182848;
    color:white;
    position:fixed;

}

.logo{

    font-size:22px;
    font-weight:bold;
    padding:30px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,.1);

}

.logo i{

    color:#4ea8ff;

}

.sidebar ul{

    list-style:none;
    padding:20px 0;

}

.sidebar li{

    margin-bottom:8px;

}

.sidebar a{

    color:white;
    text-decoration:none;
    display:flex;
    gap:12px;
    align-items:center;
    padding:15px 30px;
    transition:.3s;

}

.sidebar a:hover{

    background:#24406d;

}

.sidebar a.active{

    background:#0d6efd;

}

.main{

    margin-left:260px;
    width:calc(100% - 260px);
    display:flex;
    flex-direction:column;
    min-height:100vh;

}

.navbar{

    height:75px;
    padding:0 30px;

}

.content{

    flex:1;
    padding:35px;

}

.footer{

    background:white;
    border-top:1px solid #ddd;
    padding:20px 30px;
    display:flex;
    justify-content:space-between;

}

.card{

    border:none;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,.05);

}

</style>