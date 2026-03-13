const form = document.querySelector("#commentForm");

if(form){

form.addEventListener("submit", function(e){

e.preventDefault();

let text = document.querySelector("#comment").value;
let post_id = document.querySelector("#post_id").value;

fetch("add_comment.php",{

method:"POST",

headers:{
"Content-Type":"application/json"
},

body: JSON.stringify({
text:text,
post_id:post_id
})

})

.then(res=>res.text())
.then(data=>{

document.querySelector("#comments").innerHTML += data;

});

});

}