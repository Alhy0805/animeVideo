<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Info</title>
  <link rel="stylesheet" href="main.css" />
  <link rel="icon" href="resources/images/wasp.png" type="image/png">
</head>

<body class="accountBody">
  <?php
  session_start();
  if (!isset($_SESSION['logged_in'])) {
    header("Location: userlog.html");
    exit();
  }
  $email = $_SESSION['email'];
  $aid = $_SESSION['aid'];
  $propic = $_SESSION['propic'];
  if(!$propic){
    $propic = 'gojo.jpg';
  }
  ?>
  <script>
    var confirms;
    var indext = 0;
    document.addEventListener("DOMContentLoaded", function () {
      var colTog = document.getElementById("Collections-toggle");
      var colTogC = document.getElementById("cardListToggle");

      colTog.addEventListener("click", function () {
        if(indext == 0){
          colTogC.style.display = "block";
          indext = 1;
        }else{
          colTogC.style.display = "none";
          indext = 0;
        }
      });

      const tempAid = <?= json_encode($aid); ?>;
      const permAid = JSON.parse(tempAid);
      var arrAid = [];
      for (var a in permAid) {
        arrAid.push(permAid[a]);
      }


      fetch("http://localhost/itws02_finalboss/animegetter.php")
        .then(res => res.json())
        .then(animeList => {

          function previewCollectionCards() {
            var cardList = document.querySelector(".cardList");
            cardList.innerHTML = "";
            for (let i = 0; i < arrAid.length; i++) {
              var permAids = arrAid[i];
              let CardContainer = document.createElement("div");
              CardContainer.className = "animeCardContainer"
              let closeBtn = document.createElement("img");
              closeBtn.className = "CcloseBtn";
              closeBtn.id = permAids;
              closeBtn.src = "resources/icons/cross.png";
              closeBtn.addEventListener("click", function () {
                confirms = confirm("Do you want to delete this?");
                if (confirms == true) {
                  fetch("remove_from_list.php", {
                    method: "POST",
                    headers: {
                      "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                      anime_id: permAids
                    })
                  })
                    .then(res => res.json())
                    .then(data => {
                      if (data.success) {
                        CardContainer.remove();
                      }
                    });
                } else {
                  alert("deletion cancelled");
                }
              })

              let CardImage = document.createElement("div");
              CardImage.className = "animeCardImage";

              let img = document.createElement("img");
              img.src = animeList[permAids].image;

              CardImage.appendChild(img);


              let CardInfo = document.createElement("div");
              CardInfo.className = "animeCardInfo";

              let title = document.createElement("p");
              title.textContent = animeList[permAids].title;
              title.id = animeList[permAids].id;



              let ep = document.createElement("p");
              ep.textContent = "Episode " + animeList[permAids].episodes;

              CardInfo.appendChild(title);
              CardInfo.appendChild(ep);

              CardContainer.append(closeBtn);
              CardContainer.appendChild(CardImage);
              CardContainer.appendChild(CardInfo);

              cardList.appendChild(CardContainer);
            }
          }
          previewCollectionCards();
        })
        .catch(err => console.error(err));
    });

  </script>
  <script src="main.js"></script>
  <div class="homeWrapper">
    <a href="home.html"><img src="resources/icons/arrow-small-left.png" class="homeBtn"></a>
  </div>
  <div class="profile_pic">
    <div class="profile_pic_wrappper">
      <img src="resources/propic/<?= htmlspecialchars($propic) ?>" alt="Profile Picture" id="profilepic">
    </div>
  </div>
  <div id="aHead">
    <h2>Account: <?php echo $email ?></h2>
  </div>
  <div id="bHead">
    <h4 id="Collections-toggle">Collections</h4>
  </div>
  <div class="cardListBackground" id="cardListToggle">
    <div class="cardList"></div>
  </div>
  <div class="logOutContainer">
    <div class="logOut">
      <a href="logout.php">Logout</a>
    </div>
  </div>
</body>
</html>