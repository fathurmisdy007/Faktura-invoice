<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Secret Page</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#0f172a;
    color:white;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    height:100vh;
}

/* TIC TAC TOE */
.board{
    display:grid;
    grid-template-columns:repeat(3,100px);
    gap:10px;
    margin-bottom:30px;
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
    transition:0.2s;
}

.cell:hover{
    background:#334155;
}

/* ANIMASI */
.mark{
    animation:pop .3s ease;
}

@keyframes pop{
    0%{transform:scale(0);opacity:0}
    80%{transform:scale(1.2)}
    100%{transform:scale(1)}
}

/* REDEEM */
.redeem-box{
    margin-top:20px;
    text-align:center;
}

input{
    padding:10px;
    border:none;
    border-radius:6px;
    margin-right:10px;
}

button{
    padding:10px 15px;
    border:none;
    border-radius:6px;
    background:#38bdf8;
    color:black;
    cursor:pointer;
}

button:hover{
    background:#0ea5e9;
}

.error{
    margin-top:10px;
    color:#f87171;
}
</style>
</head>

<body>

<h2>🎮 Secret TicTacToe</h2>

<div class="board" id="board"></div>

<h3 id="status">Player X Turn</h3>

<div class="redeem-box">

<h3>🎟 Redeem Code</h3>

<input type="text" id="redeem" placeholder="Enter secret code">

<button onclick="redeem()">Redeem</button>

<div class="error" id="error"></div>

</div>


<script>

let board = ["","","","","","","","",""];
let current = "X";
let gameOver = false;

const boardEl = document.getElementById("board");
const status = document.getElementById("status");

function render(){

    boardEl.innerHTML="";

    board.forEach((cell,i)=>{

        const div=document.createElement("div");
        div.className="cell";
        div.onclick=()=>play(i);

        if(cell!=""){
            const span=document.createElement("span");
            span.className="mark";
            span.innerText=cell;
            div.appendChild(span);
        }

        boardEl.appendChild(div);
    });
}

function play(i){

    if(board[i]!=="" || gameOver) return;

    board[i]=current;

    if(checkWin()){
        status.innerText="Player "+current+" Wins!";
        gameOver=true;
    }else if(board.every(c=>c!="")){
        status.innerText="Draw!";
        gameOver=true;
    }else{
        current=current==="X"?"O":"X";
        status.innerText="Player "+current+" Turn";
    }

    render();
}

function checkWin(){

const wins=[
[0,1,2],
[3,4,5],
[6,7,8],
[0,3,6],
[1,4,7],
[2,5,8],
[0,4,8],
[2,4,6]
];

return wins.some(([a,b,c])=>{
return board[a] && board[a]==board[b] && board[a]==board[c];
});

}

render();


/* REDEEM SYSTEM */

function redeem(){

const code = document.getElementById("redeem").value.trim().toUpperCase();
const error = document.getElementById("error");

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

</script>

</body>
</html>