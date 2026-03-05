<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Secret Page</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#0f172a;
    color:white;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    height:100vh;
}

.board{
    display:grid;
    grid-template-columns:repeat(3,100px);
    gap:10px;
    margin-top:20px;
}

.cell{
    width:100px;
    height:100px;
    background:#1e293b;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:60px;
    cursor:pointer;
    border-radius:10px;
}

.cell:hover{
    background:#334155;
}

/* animasi X O */
.mark{
    animation:pop .25s ease;
}

@keyframes pop{
    0%{transform:scale(0);opacity:0}
    80%{transform:scale(1.2)}
    100%{transform:scale(1)}
}

.controls{
    margin-top:20px;
}

button{
    padding:8px 15px;
    margin:5px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.easy{
background:#22c55e;
}

.hard{
background:#ef4444;
}

.reset{
background:#38bdf8;
}

.redeem-box{
margin-top:30px;
text-align:center;
}

input{
padding:8px;
border-radius:6px;
border:none;
}

.error{
margin-top:10px;
color:#f87171;
}

</style>
</head>

<body>

<h2>🎮 Secret TicTacToe</h2>

<div class="controls">

<button class="easy" onclick="setMode('easy')">Easy AI</button>
<button class="hard" onclick="setMode('hard')">Hard AI</button>
<button class="reset" onclick="resetGame()">Reset</button>

</div>

<h3 id="status">Choose Difficulty</h3>

<div class="board" id="board"></div>


<div class="redeem-box">

<h3>🎟 Redeem Code</h3>

<input id="redeem" placeholder="Enter code">

<button onclick="redeem()">Redeem</button>

<div id="error" class="error"></div>

</div>


<script>

let board=["","","","","","","","",""];
let player="X";
let ai="O";
let difficulty=null;
let gameOver=false;

const boardEl=document.getElementById("board");
const status=document.getElementById("status");

function render(){

boardEl.innerHTML="";

board.forEach((cell,i)=>{

const div=document.createElement("div");
div.className="cell";

div.onclick=()=>playerMove(i);

if(cell!=""){
const span=document.createElement("span");
span.className="mark";
span.innerText=cell;
div.appendChild(span);
}

boardEl.appendChild(div);

});

}

function setMode(mode){

difficulty=mode;
status.innerText="Mode: "+mode.toUpperCase()+" | Your Turn";

resetGame();

}

function resetGame(){

board=["","","","","","","","",""];
gameOver=false;

if(difficulty){
status.innerText="Mode: "+difficulty.toUpperCase()+" | Your Turn";
}

render();

}

function playerMove(i){

if(gameOver || board[i]!="" || !difficulty) return;

board[i]=player;

if(checkWinner(board,player)){
status.innerText="You Win!";
gameOver=true;
render();
return;
}

if(boardFull()){
status.innerText="Draw";
gameOver=true;
render();
return;
}

aiMove();

render();

}

function aiMove(){

let move;

if(difficulty==="easy"){

let empty=board
.map((v,i)=>v==""?i:null)
.filter(v=>v!=null);

move=empty[Math.floor(Math.random()*empty.length)];

}else{

move=minimax(board,ai).index;

}

board[move]=ai;

if(checkWinner(board,ai)){
status.innerText="AI Wins";
gameOver=true;
}

}

function boardFull(){
return board.every(c=>c!="");
}

function checkWinner(b,p){

const wins=[
[0,1,2],[3,4,5],[6,7,8],
[0,3,6],[1,4,7],[2,5,8],
[0,4,8],[2,4,6]
];

return wins.some(([a,b2,c])=>b[a]==p&&b[b2]==p&&b[c]==p);

}


/* HARD AI - MINIMAX */

function minimax(newBoard,playerTurn){

let avail=newBoard
.map((v,i)=>v==""?i:null)
.filter(v=>v!=null);

if(checkWinner(newBoard,player)) return {score:-10};
if(checkWinner(newBoard,ai)) return {score:10};
if(avail.length===0) return {score:0};

let moves=[];

for(let i=0;i<avail.length;i++){

let move={};

move.index=avail[i];

newBoard[avail[i]]=playerTurn;

if(playerTurn==ai){

let result=minimax(newBoard,player);
move.score=result.score;

}else{

let result=minimax(newBoard,ai);
move.score=result.score;

}

newBoard[avail[i]]="";

moves.push(move);

}

let bestMove;

if(playerTurn===ai){

let bestScore=-9999;

for(let i=0;i<moves.length;i++){

if(moves[i].score>bestScore){

bestScore=moves[i].score;
bestMove=i;

}

}

}else{

let bestScore=9999;

for(let i=0;i<moves.length;i++){

if(moves[i].score<bestScore){

bestScore=moves[i].score;
bestMove=i;

}

}

}

return moves[bestMove];

}


/* REDEEM CODE */

function redeem(){

const code=document.getElementById("redeem").value.trim().toUpperCase();
const error=document.getElementById("error");

if(code==="GODISONE"){

window.location.href="https://image.idntimes.com/post/20230528/img-20230528-080916-7da2d7188e7883848f03dea919bad331.jpg";
return;

}

if(code==="IAMHUMAN"){

window.location.href="https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcTkUy73eAEltqBJBDabcEyQlZJvpxW5ds9BUXCYgLfRBlkbhWZ9";
return;

}

error.innerText="Invalid Redeem Code";

}

render();

</script>

</body>
</html>