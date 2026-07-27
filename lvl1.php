<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    /*

    Username: Admin   
    Password: csgCTF{B3d-Commit-2-Git}


    */
    
    <title>Panda Barid</title>
    <style>
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#fff;
    color:#000;
    max-width:900px;
    margin:auto;
    padding:40px;
}

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:80px;
}

nav{
    display:flex;
    gap:20px;
    align-items:center;
}

nav a{
    color:#000;
    text-decoration:none;
}

nav a:hover{
    text-decoration:underline;
}

.github{
    display:flex;
    align-items:center;
}

.hero{
    padding:80px 0;
}

.hero h2{
    font-size:42px;
    margin-bottom:20px;
}

.hero p{
    max-width:600px;
    line-height:1.7;
    margin-bottom:35px;
}

.button{
    display:inline-block;
    border:2px solid #000;
    color:#000;
    text-decoration:none;
    padding:12px 24px;
}

.button:hover{
    background:#000;
    color:#fff;
}

footer{
    margin-top:120px;
    border-top:1px solid #000;
    padding-top:20px;
}

    </style>



</head>
<body>

    
<header>
    <h1>Panda Barid</h1>

    <nav>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Projects</a>
        <a href="#">Contact</a>

        <a class="github" href="https://github.com/yourusername" target="_blank">
            <svg viewBox="0 0 16 16" width="22" height="22" fill="currentColor">
                <path d="M8 0C3.58 0 0 3.58 0 8a8.01 8.01 0 005.47 7.59c.4.07.55-.17.55-.38
                0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13
                -.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66
                .07-.52.28-.87.5-1.07-1.78-.2-3.64-.89-3.64-3.95
                0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12
                0 0 .67-.21 2.2.82a7.6 7.6 0 014.01 0c1.53-1.04
                2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.28.82 2.15
                0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48
                0 1.07-.01 1.93-.01 2.2
                0 .21.15.46.55.38A8.01 8.01 0 0016 8c0-4.42-3.58-8-8-8z"/>
            </svg>
        </a>
    </nav>
</header>

<main>

    <section class="hero">
        <h2>Fresh. Cold. Natural.</h2>

        <p>
            Crafted from Nature, Served with Care.

        </p>

        <img width="300" src="https://imgs.search.brave.com/CPlkRMxwZVvW_vP-uPD8cdnq7t81EryTOfEUXGjF-t0/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5nZXR0eWltYWdl/cy5jb20vaWQvMTMz/NzMwNzIyNC9waG90/by9nbGFzcy1vZi1k/YWxnb25hLWljZWQt/bWF0Y2hhLXRlYS5q/cGc_cz02MTJ4NjEy/Jnc9MCZrPTIwJmM9/NFpHaGFsZG5CNlVQ/SnhTNHZSYnp1cmpQ/RkFGNHNzWnJ0blJJ/NnNVSXkxOD0">

        
    </section>
    <a class="button" href="#">Order now</a>

</main>

<footer>
    <p>© <?php echo date("Y"); ?> Panda Barid</p>
</footer>

</body>
</html>
