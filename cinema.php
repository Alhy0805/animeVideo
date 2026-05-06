<?php
session_start();
  if (!isset($_SESSION['logged_in'])) {
    header("Location: userlog.html");
    exit();
  }
$email = $_SESSION['email'];
$propic = $_SESSION['propic'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema</title>
    <link rel="stylesheet" href="main.css">
    <style>

        
    </style>
</head>

<body id="cinemaBody">
  <div class="home_btn">
      <a href="home.html">
        <img src="resources/icons/arrow-small-left.png">
      </a>
  </div>
  <div class="waspLogo">
    <img src="resources/images/wasp.png">
  </div>
  <div class="cinemaLogo">
    <img src="resources/icons/cinema.png">
  </div>
    <div class="body2">
        <div class="comment_body_wrapper">
            <div class="comment_body" id="commentB">
                <div id="comentHead">
                    Comment Section
                </div>
                <div class="commentInputArea">
                    <textarea cols="auto" rows="1" id="commentValue"></textarea>
                    <input type="button" value="Enter" id="enterComment">
                </div>
                <div class="comment_section_true" id="cst">
                </div>
            </div>
        </div>
        <div class="cinemaBody">
            <div class="cinemaVideoContainer">
                <div class="cinemaVideoPlayer">
                    <video src="resources/videos/frieren.mp4" id="cinemaVideo" controls autoplay muted loop></video>
                </div>
            </div>
            <div class="joinBtnContainer" id="joinBtnC">
                <input type="button" value="Join" class="joinBtn" id="join-Btn">
            </div>
            <div class="currentPeopleWatchingContainer">
                <div class="currentPeopleWatchingWrapper">
                    <h3>Online Users: <span id="userNumber"></span></h3>
                </div>
            </div>
            <div class="userContainer" id="user_Container">
            </div>
        </div>
    </div>
    <script>
       
    var commentEnterBtn = document.getElementById("enterComment");
    var commentBody = document.getElementById("commentB");
    var userNum = document.getElementById("userNumber");
    var userContainer = document.getElementById("user_Container");
    var joinBtn = document.getElementById("join-Btn");
    var joinBtnContainr = document.getElementById("joinBtnC");
    var commentV = document.getElementById("commentValue");
    var userComment = document.getElementById("cst");

    const currentUser = <?= json_encode($email) ?>;
    const currentPropic = <?= json_encode($propic) ?>;
    var userArr = [];
   
    
    fetch("allusergetter.php")
    .then(res => res.json())
    .then(data => {
      userArr = data.users;        
      userNum.innerText = data.count;
      
    });
     

    

    document.addEventListener("DOMContentLoaded", function () {
    
    
        
        joinBtn.addEventListener("click", function () {
            userArr.push({
              email: currentUser,
              propic: "<?= htmlspecialchars($propic) ?>"
            });
            commentBody.style.display = "block";
            var commentDiv = document.createElement("div");
            commentDiv.className = "comments";
            userComment.appendChild(commentDiv);
            commentDiv.innerText = currentUser + ": Has joined the chat"
            userContainer.innerText = userArr.length;
            userContainer.style.display = "flex";
            function userList() {
              userContainer.innerHTML = "";

              for (let i = 0; i < userArr.length; i++) {
                let newDiv = document.createElement("div");
                newDiv.className = "userProfileContainer";
            
                let newImg = document.createElement("img");
                if(userArr[i].propic){
                    newImg.src = "resources/propic/" + userArr[i].propic;
                }else{
                    newImg.src = "resources/propic/gojo.jpg";
                }
                
                newImg.className = "usersProfile";
            
                let newText = document.createElement("p");
                newText.innerText = userArr[i].email;
                newText.className = "userNames";
            
                newDiv.appendChild(newImg);
                newDiv.appendChild(newText);
                userContainer.appendChild(newDiv);
              }
            }

            userList();
            joinBtn.style.display = "none";
            userContainer.innerHTML = "";
            userNum.innerText = userArr.length;
            userList();
        })
        commentEnterBtn.addEventListener("click", function(){
            let newCom = commentV.value;
            
            if(newCom != ""){
            let newComDiv = document.createElement("div");
            newComDiv.className = "comments";
            newComDiv.innerText = currentUser + ": " + newCom;
            userComment.appendChild(newComDiv);
            commentV.value = "";
            }
        })
    })
    
    </script>

</html>