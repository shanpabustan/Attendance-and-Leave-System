// FOR HOVERED CLASS TO SELECTED ITEMS
let list = document.querySelectorAll(".navigation li");

function activeLink(){
    list.forEach((item => {
        item.classList.remove("hovered");
    }));
    this.classList.add("hovered");
}
list.forEach((item) => item.addEventListener("mouseover", activeLink));


// REAL-TIME DATE AND TIME
    function updateDateTime() {
        var now = new Date();
        var dateTimeString = now.toLocaleString();
        document.getElementById('datetime').innerText = dateTimeString;
    }
    setInterval(updateDateTime, 1000); // Update every second


// MENU TOGGLE
let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");

toggle.onclick = function (){
    navigation.classList.toggle("active");
    main.classList.toggle("active");
};





    