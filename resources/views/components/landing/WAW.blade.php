<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Developer Secret Arena</title>

<style>

body{
font-family:sans-serif;
background:#020617;
color:white;
display:flex;
flex-direction:column;
align-items:center;
justify-content:center;
height:100vh;
}

.board{
display:grid;
grid-template-columns:repeat(3,110px);
gap:10px;
margin-top:20px;
}

.cell{
width:110px;
height:110px;
background:#1e293b;
display:flex;
align-items:center;
justify-content:center;
font-size:46px;
cursor:pointer;
border-radius:12px;
transition:0.2s;
}

.cell:hover{
background:#334155;
}

.cell span{
display:inline-block;
animation:pop 0.25s ease;
}

@keyframes pop{

0%{transform:scale(0.2);opacity:0;}
70%{transform:scale(1.3);}
100%{transform:scale(1);opacity:1;}

}

.win{
box-shadow:0 0 20px #22c55e;
}

button{
margin-top:15px;
padding:10px 20px;
border:none;
background:#22c55e;
color:white;
border-radius:8px;
cursor:pointer;
}

input{
margin-top:20px;
padding:8px;
border-radius:6px;
border:none;
}

#status{
margin-top:10px;
font-size:18px;
}

</style>
</head>

<body>

<h2>Developer Secret Arena</h2>

<div id="status">Your Turn (X)</div>

<div class="board">

<div class="cell"></div>
<div class="cell"></div>
<div class="cell"></div>

<div class="cell"></div>
<div class="cell"></div>
<div class="cell"></div>

<div class="cell"></div>
<div class="cell"></div>
<div class="cell"></div>

</div>

<button onclick="restart()">Restart</button>

<br>

<input type="text" id="redeem" placeholder="Enter redeem code">
<button onclick="redeem()">Redeem</button>

<script>

let cells=document.querySelectorAll(".cell")

let board=["","","","","","","","",""]

let human="X"
let ai="O"

let gameActive=true

cells.forEach((cell,i)=>{

cell.addEventListener("click",()=>playerMove(i))

})

function playerMove(i){

if(board[i]!=="" || !gameActive) return

board[i]=human
cells[i].innerHTML="<span>X</span>"

if(checkWinner(board,human)){
highlightWinner(human)
endGame("You Win 🎉")
return
}

if(isDraw()){
endGame("Draw")
return
}

setTimeout(aiMove,300)

}

function aiMove(){

let empty=[]

for(let i=0;i<9;i++){
if(board[i]=="") empty.push(i)
}

let move=empty[Math.floor(Math.random()*empty.length)]

board[move]=ai

cells[move].innerHTML="<span>O</span>"

if(checkWinner(board,ai)){
highlightWinner(ai)
endGame("AI Wins 🤖")
return
}

if(isDraw()){
endGame("Draw")
}

}

function checkWinner(b,p){

let win=[

[0,1,2],
[3,4,5],
[6,7,8],

[0,3,6],
[1,4,7],
[2,5,8],

[0,4,8],
[2,4,6]

]

return win.some(c=>
b[c[0]]==p &&
b[c[1]]==p &&
b[c[2]]==p
)

}

function highlightWinner(player){

let combos=[

[0,1,2],
[3,4,5],
[6,7,8],

[0,3,6],
[1,4,7],
[2,5,8],

[0,4,8],
[2,4,6]

]

combos.forEach(c=>{

if(
board[c[0]]===player &&
board[c[1]]===player &&
board[c[2]]===player
){

cells[c[0]].classList.add("win")
cells[c[1]].classList.add("win")
cells[c[2]].classList.add("win")

}

})

}

function isDraw(){
return !board.includes("")
}

function endGame(msg){

document.getElementById("status").innerText=msg
gameActive=false

}

function restart(){

board=["","","","","","","","",""]

cells.forEach(c=>{
c.innerHTML=""
c.classList.remove("win")
})

gameActive=true

document.getElementById("status").innerText="Your Turn (X)"

}

function redeem(){

let code=document.getElementById("redeem").value

if(code==="GODISONE"){

window.location.href="https://image.idntimes.com/post/20230528/img-20230528-080916-7da2d7188e7883848f03dea919bad331.jpg"

}else{

alert("Invalid Code")

}

}

</script>

</body>
</html>