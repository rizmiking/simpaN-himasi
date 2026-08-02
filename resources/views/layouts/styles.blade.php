<style>
html,
body{

    height:100%;

}

body{

    background:#f4f7fb;

    margin:0;

    overflow-x:hidden;

    font-family:"Segoe UI",sans-serif;

}

.app-wrapper{

    display:flex;

    min-height:100vh;

}

.main-wrapper{

    margin-left:260px;

    width:calc(100% - 260px);

    display:flex;

    flex-direction:column;

    min-height:100vh;

}

.content{

    flex:1;

    padding:30px;

}

@media(max-width:992px){

    .sidebar{

        transform:translateX(-100%);

    }

    .main-wrapper{

        margin-left:0;

        width:100%;

    }

}

.sidebar{

    width:260px;
    min-height:100vh;
    background:#182848;
    color:white;

    position:fixed;
    left:0;
    top:0;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.sidebar-header{

    padding:30px 25px;
    border-bottom:1px solid rgba(255,255,255,.08);

}

.logo{

    color:white;
    text-decoration:none;

    display:flex;
    align-items:center;

    gap:12px;

    font-size:22px;

    font-weight:700;

}

.logo i{

    color:#4ea8ff;

    font-size:28px;

}

.sidebar-menu{

    padding:20px 15px;

}

.menu-item{

    display:flex;

    align-items:center;

    gap:15px;

    text-decoration:none;

    color:#cfd8dc;

    padding:13px 18px;

    border-radius:12px;

    margin-bottom:8px;

    transition:.25s;

}

.menu-item:hover{

    background:#23395d;

    color:white;

}

.menu-item.active{

    background:#0d6efd;

    color:white;

    font-weight:600;

}

.menu-item i{

    font-size:18px;

}

.sidebar-footer{

    padding:20px;

    border-top:1px solid rgba(255,255,255,.08);

}

.user-info{

    display:flex;

    gap:12px;

    align-items:center;

}

.avatar{

    width:45px;

    height:45px;

    border-radius:50%;

    background:#0d6efd;

    display:flex;

    justify-content:center;

    align-items:center;

    font-weight:bold;

}

</style>