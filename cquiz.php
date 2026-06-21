<!DOCTYPE html>
<html>

<head>
  <title>Quiz</title>
  <link rel="stylesheet" href="quiz.css">
  <script src="https://kit.fontawesome.com/465b9cc9e6.js" crossorigin="anonymous"></script>
  <style>
    * a{
    text-decoration:none;
    color:#333333;	
}
* a:hover{
    text-decoration: underline;
}
body{
    margin:0px;
    padding:0px;
}
#mainarea{
    width:1520px;
    height:1840px;
}
#toparea{
    width:auto;
    height:35px;
    background:#34362D;
}
#tbox1{
    width:160px;
    height:35px;
    background:none;
    position:relative;
    left:200px;
    float:left;
}
#tbox1 h5{
    color:rgb(255,255,255);
    font:bold 11px arial;
    padding:4px 2px;
    line-height:15px;
    position:relative;
    top:-16px;
}
#tbox1 h5:hover{
    color:#A6B71B;
}
#tbox1 h4{
    color:#FFF;
    font:bold 11px arial;
    padding:4px 2px;
    line-height:15px;
    position:relative;
    top:-77px;
}
#tbox1 h4:hover{
    color:#A6B71B;
}
#tbox2{
    width:130px;
    height:15px;
    background:none;
    float:left;
    position:relative;
    left:783px;
    padding:10px 9px;
    border-left:solid 1px #6F7360;
}
#tbox2 h5{
    color:rgb(255,255,255);
    position:relative;
    top:-17px;
    font:11px times;
}
#tbox2:hover{
    background:#A6B71B;
}
#tbox3{
    width:22px;
    height:25px;
    background:none;
    padding:5px 10px;
    float:left;
    position:relative;
    left:781px;
}
#tbox3:hover{
    background:#A6B71B;
}
#tbox4{
    width:22px;
    height:25px;
    background:none;
    padding:5px 10px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:781px;
}
#tbox4 ul{
    list-style:none;
    margin:0px -11px;
    padding:0px;
}
#tbox4 ul li a:link,#tbox4 ul li a:visited{
    background:#34362D;
    color:#fff;
    padding:5px 10px;
    font:15px arial;
    display:none;
    border-bottom:solid 1px #6F7360;
}
#tbox4 ul li a:hover{
    background:#fff;
    color:#000;
}
#tbox4 ul li:last-child a:link{
    background:#fff;
    color:#000;
}
#tbox4 ul li:last-child a:hover{
    background:grey;
    color:#fff;
}
#tbox4:hover{
    background:#A6B71B;
}
#tbox4:hover ul li a{
    display:block;
    position:relative;
    z-index:2000;
}
#tbox5{
    width:20px;
    height:25px;
    background:none;
    padding:5px 10px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:781px;
}
#tbox5 ul{
    list-style:none;
    margin:0px -10px;
    padding:0px;
}
#tbox5 ul li a:link{
    width:20px;
    background:#34362D;
    color:none;
    padding:5px 10px;
    font:15px arial;
    display:none;
    border-bottom:solid 1px #6F7360;					
}
#tbox5:hover{
    background:#A6B71B;
}
#tbox5:hover ul li a{
    display:block;
    position:relative;
    z-index:2000;
}
#tbox5 ul li:hover a{
    background:#fff;
}
#tbox6{
    width:22px;
    height:25px;
    background:none;
    padding:5px 10px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:781px;
}
#tbox6:hover{
    background:#A6B71B;
}
#tbox7{
    width:60px;
    height:30px;
    background:none;
    padding:2px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:780px;
}
#tbox7 h5{
    color:rgb(255,255,255);
    font:12px times;
    padding:3px 2px 2px 5px;
    position:relative;
    top:-15px;
}
#tbox7:hover{
    background:#A6B71B;
}

#menuarea{
    width:100%;
    height:100px;
    background:#fff;
    border-right:solid 1px #E2E2DC;
    position:sticky;
    top:0px;
    z-index:1500;
}
#mbox{
    width:280px;
    height:100px;
    background:none;
    position:relative;
    left:185px;
}
#logo{
    width:80px;
    height:90px;
    background:none;
    margin:0px;
    padding:5px 10px;
    float:left;
    position:relative;
    left:165px;
}
#text{
    width:185px;
    height:70px;
    background:none;
    padding:0px 0px;
    float:left;
    position:relative;
    left:155px;
}
#text h4{
    font:bold 22px arial;
    line-height:1px;
    position:relative;
    top:10px;
    left:9px;
}
#text h6{
    font:16px georgia;
    line-height:0px;
    color:#373744;
    position:relative;
    top:-6px;
    left:9px;
    letter-spacing:1px;
}
#home{
    color:#333333;
    width:72px;
    height:20px;
    background:none;
    position:relative;
    left:230px;
    float:left;
    text-align:center;
}
#home a:link{
    width:auto;
    color:#333333;
    text-decoration:none;
    font:15px arial;
    display:block;
    padding:40px 0px;
}
#home a:hover{
    background:#EEEEEE;
    text-decoration:underline;
}
.menu{
    width:129px;
    height:20px;
    position:relative;
    left:230px;
    float:left;
    text-align:center;
    padding:40px 1px;
    border-left:solid 1px #E2E2DC;
    font:15px arial;
}
.menu a:link,.menu a:visited{
    padding:40px 1px; 
}
.menu:hover{
    background:#EEEEEE;
}
.menu ul{
    list-style:none;
    margin:43px -2px;
    padding:0px;
}
.menu ul li{
    float:left;
    background:#fff;
}
.menu ul li a:link,.menu ul li a:visited{
    width:200px;
    font:15px arial;
    text-align:left;
    margin:0px;
    padding:5px 20px;
    border-bottom:none;
    display:none;
    z-index:1500;
    transition:all 0.6s;
}
.menu:hover ul li a{
    display:block;
}
.menu ul li:hover a{
    transform:translate(10px);
}
.menu ul li ul{
    display:none;
}
.menu ul li:hover ul{
    width:250px;
    display:block;
    position:absolute;
    margin:-27px 0px 0px 240px;
    background:#fff;
}
.menu ul li ul li{
        transition-property: all;
        transition-duration: 0.6s;
}
.menu ul li ul li:hover{
        transform:translateX(10px);
}
#nmenu{
    width:110px;
    height:20px;
    background:none;
    position:relative;
    left:230px;
    color:#333333;
    float:left;
    text-align:center;
    padding:40px 0px;
    border-left:solid 1px #E2E2DC;
    border-right:solid 1px #E2E2DC;
    font:15px arial;
}
#nmenu a:link{
    padding:40px 1px;
}
#nmenu:hover{
    background:#EEE;
}



    * {
      padding: 0px;
      margin: 0px;
    }

    body {
    font-family: Arial, sans-serif;
    text-align: center;
  }
   
  #quiz-container {
    width: 80%;
    margin: 40px auto;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }
  
  #question-container {
    margin-bottom: 20px;
  }
  .hide{
    display: none;
  }
  #question {
    font-size: 24px;
    font-weight: bold;
  }
  
  .answers-container {
    margin-top: 20px;
  }
  
  .answer-button {
    width: 45%;
    margin: 10px;
    padding: 3%;
    font-size: 3vh;
    border: none;
    border-radius: 10px;
    background-color: #4CAF50;
    color: #fff;
    cursor: pointer;
  }
  
  .answer-button:hover {
    background-color: #3e8e41;
  }
  
  #score-container {
    margin-top: 20px;
  }
  
  #score {
    font-size: 18px;
    font-weight: bold;
  }
  .rebutton{
    border-radius: 10px;
    border: none;
    background-color: #4CAF50;
    padding: 2%;
    color: #ffffff;
    
  }
  .rebutton:hover {
    background-color: #3e8e41;
  }
  #takename{
    width: 20vw;
  }
  #chngname{
    border: none;
    background-color:#4CAF50;
    color: #fff;
    border-radius: 5px;
    padding: 4px;
  }
  #chngname:hover{
    background-color: #3e8e41;
  }
  #Fisrttime{
   position: relative;
   top: 10vh;
   box-shadow: 0px 0px 12px 2px gray;
   padding: 20px;
   margin: 0px 10vh;
  }
  #Fisrttime h2{
    font-size: 30px;
  }
  #Fisrttime input{
    border: none;
    background:radial-gradient(circle at center,#524f4f,#000);
    height: 40px;
    color: #fff;
  }
  input::placeholder{
    color: #fff;
  }
  #Fisrttime button{
    border: none;
    background-color:#4CAF50;
    color: #fff;
    border-radius: 5px;
    padding: 4px;
    margin-top: 30px;
  }
    body {
      display: flex;
      flex-direction: column;
      height: 100vh;
      width: 100vw;

    }

    label {
      height: 10px;
      width: 40px;
      position: relative;
      display: block;
      background-color: #ebebeb;
      border-radius: 200px;
      box-shadow: inset 0px 5px 15px rgba(0, 0, 0, 0.4), inset 0px -5px 15px rgba(255, 255, 255, 0.4);
      cursor: pointer;
      transition: 0.3s;
    }

    label:after {
      content: "";
      width: 10px;
      height: 10px;
      position: absolute;
      top: 0px;
      left: 0px;
      background: linear-gradient(180deg, #ffcc89, #d8860b);
      border-radius: 180px;
      box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.2);
      transition: 0.3s;
    }

    input {
      width: 0;
    }

    input:checked+label {
      background: #242424;
    }

    input:checked+label:after {
      left: 40px;
      transform: translateX(-100%);
      background: linear-gradient(180deg, #777, #3a3a3a);
    }

    label:active:after {
      width: 20px;
    }

    .background {
      width: 100vw;
      height: 100vh;
      background: #fff;
      z-index: -1;
      position: absolute;
      transition: 0.3s;
    }
    input:checked+label+.background {
      background: #5d5c5c;
      color: #fff;
    }
    input:checked+label+.background{
      background: #5d5c5c;
      color: #fff;
    }
    
  </style>
</head>

<body>
<?php include('header.php');?>
  <input type="checkbox" id="darkmode-toggle" />
  <label for="darkmode-toggle"></label>
  <div class="background"> </div>
  <div class="con">
    <div id="Fisrttime">
        <h2>Please enter your name</h2>
        <div class="center">
            <input type="text" id="Name" style="width: 20vh;" placeholder="enter your name"><br>
            <div id="error"></div>
            <button onclick="userInput()" id="submit">Submit</button>
        </div>
    </div>

    <div id="secView" class="hide">
       
  <div id="con">
    <h1>Quiz</h1>
    <div id="quiz-container">
      <div id="question-container">
        <p id="question"></p>
      </div>
      <div id="answers-container">
        <button id="answer1" class="answer-button"></button>
        <button id="answer2" class="answer-button"></button>
        <button id="answer3" class="answer-button"></button>
        <button id="answer4" class="answer-button"></button>
      </div>
      <div id="score-container">
        Welcome <span id="secName"></span> <p id="score">Score: 0</p><button onclick="reset()" id="chngname">change name</button>
      </div>
    </div>
  </div> 
  
</div>
</div>

 <script>
  var quizContainer = document.getElementById('quiz-container');
var questionContainer = document.getElementById('question-container');
var answersContainer = document.getElementById('answers-container');
var scoreContainer = document.getElementById('score-container');
var scoreElement = document.getElementById('score');
let score = 0;
let currentQuestion = 0;
let questions = [];

fetch("https://opentdb.com/api.php?amount=10&category=18&difficulty=medium&type=multiple")
  .then(response => response.json())
  .then(data => {
    questions = data.results;
    displayQuestion();
  });

function displayQuestion() {
  const question = questions[currentQuestion];
  const questionElement = document.getElementById('question');
  questionElement.textContent = question.question;

  const answers = question.incorrect_answers.concat(question.correct_answer);
  shuffleArray(answers);

  for (let i = 0; i < 4; i++) {
    const answerButton = document.getElementById(`answer${i + 1}`);
    answerButton.textContent = answers[i];
    answerButton.addEventListener('click', checkAnswer);
  }
}

function checkAnswer(event) {
  const answer = event.target.textContent; 
  const correctAnswer = questions[currentQuestion].correct_answer;

  if (answer === correctAnswer) {
    score++;
    scoreElement.textContent = `Score: ${score}`;
  }
  else{
    alert("worrng answer! | correct asnwer is "+correctAnswer)
  }

  currentQuestion++;
  if (currentQuestion <=9 ) {
    displayQuestion();
  } else {
    quizContainer.innerHTML = `<h2>Quiz Complete!</h2><h1>Welldone </h1><div><span id="secName"></span><div><p>Your final score is ${score} out of 10.</p> <br>  <button onclick="location.reload();" class="rebutton"><i class="fa-solid fa-rotate-right"></i></button>`;
  }
}

function shuffleArray(array) {
  for (let i = array.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [array[i], array[j]] = [array[j], array[i]];
  }
}



 window.addEventListener("load", function () {
            if (localStorage.getItem("Name") !== null) {
                document.getElementById("Fisrttime").classList.add("hide")
                document.getElementById("secView").classList.remove("hide")
                document.getElementById("secName").innerHTML = localStorage.getItem("userName");
            }
        })
        function userInput() {
            if (document.getElementById("Name").value == "") {
                document.getElementById("error").innerHTML = "Enter a name first"
                return;
            }
            else {
                localStorage.setItem("Name", document.getElementById("Name").value);
                document.getElementById("Fisrttime").classList.add("hide");
                document.getElementById("secName").innerHTML = localStorage.getItem("Name");
                document.getElementById("secView").classList.remove("hide");
            }
        }
        function reset() {
            document.getElementById("Fisrttime").classList.remove("hide")
            document.getElementById("secView").classList.add("hide")
        }
 </script>
</body>

</html>