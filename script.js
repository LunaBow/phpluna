function updateCharacter() {
    const bodyShape = document.getElementById("body-type").value;
    const bodyColour = document.getElementById("body-colour").value;
    const eyeShape = document.getElementById("eye-style").value;
    const eyeColour = document.getElementById("eye-colour").value;
    console.log(bodyShape);

    document.getElementById("body-preview").src =
        //"pictures/body/" + bodyShape + "_"".png";
        `pictures/body/${bodyShape}_${bodyColour}.png`;

    document.getElementById("eyes-preview").src =
        //"pictures/eyes/" + eyeShape + ".png";
        `pictures/eyes/${eyeShape}_${eyeColour}.png`;
}


function feedPet() {
    let hunger = parseInt(document.getElementById("hunger").innerText);
    hunger += 10;
    if (hunger > 100) hunger = 100;
    document.getElementById("hunger").innerText = hunger.toString();
    fetch("action.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=feed"
    });
}

function playWithPet() {
    let happiness = parseInt(document.getElementById("happiness").innerText);
    happiness += 10;
    if (happiness > 100) happiness = 100;
    document.getElementById("happiness").innerText = happiness.toString();
    fetch("action.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=play"
    });
}

function cleanPet() {
    let hygiene = parseInt(document.getElementById("hygiene").innerText);
    hygiene += 10;
    if (hygiene > 100) hygiene = 100;
    document.getElementById("hygiene").innerText = hygiene.toString();
    fetch("action.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=clean"
    });
}

function updateStats() {
    let hunger = parseInt(document.getElementById("hunger").innerText);
    let happiness = parseInt(document.getElementById("happiness").innerText);
    let hygiene = parseInt(document.getElementById("hygiene").innerText);
    console.log("Updating stats...");

    hunger -= 3;
    happiness -= 5;
    hygiene -= 10;
    if (hunger < 0) hunger = 0;
    if (happiness < 0) happiness = 0;
    if (hygiene < 0) hygiene = 0;

    document.getElementById("hunger").innerText = hunger.toString();
    document.getElementById("happiness").innerText = happiness.toString();
    document.getElementById("hygiene").innerText = hygiene.toString();
    fetch("action.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "action=loseStats"
    })
}

setInterval(updateStats, 12000); // Update stats every minute