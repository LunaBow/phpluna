<?php
session_start();

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="chara_style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="page">
    <header class="page-header">
        <h1>Character Creation</h1>
        <p class="subtitle">Build your little pet and preview it live.</p>
    </header>

    <div class="layout">
        <form class="card form-card" action="action.php" method="POST">
            <div class="field">
                <label>Character Name</label>
                <input type="text" name="pet-name" placeholder="e.g. Mochi" />
            </div>

            <div class="row">
                <div class="field">
                    <label>Body Type</label>
                    <select name="body-type" id="body-type" onchange="updateCharacter()">
                        <option value="circleBody">Round</option>
                        <option value="squareBody">Square</option>
                        <option value="triangleBody">Triangle</option>
                    </select>
                </div>

                <div class="field">
                    <label>Body Colour</label>
                    <select name="body-colour" id="body-colour" onchange="updateCharacter()">
                        <option value="red">Red</option>
                        <option value="green">Green</option>
                        <option value="blue">Blue</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label>Eye Style</label>
                    <select name="eye-style" id="eye-style" onchange="updateCharacter()">
                        <option value="bigEyes">Big</option>
                        <option value="smallEyes">Small</option>
                        <option value="squareEyes">Square</option>
                    </select>
                </div>

                <div class="field">
                    <label>Eye Colour</label>
                    <select name="eye-colour" id="eye-colour" onchange="updateCharacter()">
                        <option value="black">Black</option>
                        <option value="green">Green</option>
                        <option value="blue">Blue</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="characterCreate" value="create">Create</button>

            <div class="hint">
                Tip: you can change options anytime — the preview updates instantly.
            </div>
        </form>

        <div class="card preview-card">
            <div class="preview-title">
                <h2>Preview</h2>
                <span class="badge">Your Pet:</span>
            </div>

            <div class="preview-area">
                <img src="pictures/body/circleBody_red.png" alt="body preview" class="body-preview" id="body-preview">
                <img src="pictures/eyes/bigEyes_black.png" alt="eyes preview" class="eyes-preview" id="eyes-preview">
            </div>

            <div class="session">
                <?php
                if(isset($_SESSION['username'])){
                    echo $_SESSION['username']."'s Pet";
                }
                else {
                    echo "no username set";
                }
                ?>
            </div>
        </div>
    </div>
</div>
</body>


<script>

</script>