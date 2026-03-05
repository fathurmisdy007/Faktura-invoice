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

h2{
margin-bottom:5px;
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

0%{
transform:scale(0.2);
opacity:0;
}

70%{
transform:scale(1.3);
}

100%{
transform:scale(1);
opacity:1;
}

}

button{
margin-top:15px;
padding:10px 20px;
border:none;
background:#22c55e;
color:white;
border-radius:8px;
cursor:pointer;
font-size:15px;
}

select{
margin-top:10px;
padding:6px;
border-radius:6px;
}

#status{
margin-top:5px;
font-size:18px;
}

</style>
</head>

<body>

<h2>Developer Secret Arena</h2>

<select id="difficulty">
<option value="easy">AI Easy</option>
<option value="hard">AI Hard</option>
</select>

<div id="status">
Your Turn (X)
</div>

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

let difficulty=document.getElementById("difficulty").value

let move

if(difficulty==="easy"){

let empty=[]

for(let i=0;i<9;i++){
if(board[i]=="") empty.push(i)
}

move=empty[Math.floor(Math.random()*empty.length)]

}else{

let bestScore=-Infinity

for(let i=0;i<9;i++){

if(board[i]==""){

board[i]=ai

let score=minimax(board,0,false)

board[i]=""

if(score>bestScore){
bestScore=score
move=i
}

}

}

}

board[move]=ai

cells[move].innerHTML="<span>O</span>"

if(checkWinner(board,ai)){
endGame("AI Wins 🤖")
return
}

if(isDraw()){
endGame("Draw")
}

}

function minimax(board,depth,isMax){

if(checkWinner(board,ai)) return 10-depth
if(checkWinner(board,human)) return depth-10
if(!board.includes("")) return 0

if(isMax){

let best=-Infinity

for(let i=0;i<9;i++){

if(board[i]==""){

board[i]=ai
let score=minimax(board,depth+1,false)
board[i]=""

best=Math.max(score,best)

}

}

return best

}else{

let best=Infinity

for(let i=0;i<9;i++){

if(board[i]==""){

board[i]=human
let score=minimax(board,depth+1,true)
board[i]=""

best=Math.min(score,best)

}

}

return best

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

function isDraw(){
return !board.includes("")
}

function endGame(msg){

document.getElementById("status").innerText=msg

gameActive=false

}

function restart(){

board=["","","","","","","","",""]

cells.forEach(c=>c.innerHTML="")

gameActive=true

document.getElementById("status").innerText="Your Turn (X)"

}

</script>

</body>
</html>