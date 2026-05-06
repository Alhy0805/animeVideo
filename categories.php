<?php
        session_start();

        if (!isset($_SESSION['logged_in'])) {
            header("Location: userlog.html");
            exit();
        }
        $email = $_SESSION['email'];
        $aid = $_SESSION['aid'];
      ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Categories</title>
    <link rel="icon" href="resources/images/wasp.png" type="image/png">


    <style>
      body {
        font-family: Arial, sans-serif;
        padding: 20px;
        background-color: #000;
      }
      .Home {
        text-decoration: none;
        color: rgba(255, 255, 255, 0.6);
        transition: 0.3s;
      }

      .Home:hover {
        color: white;
        transition: 0.3s;
      }

      .homeBtn{
        width: 30px;
      }

      input[type="button"] {
        padding: 8px 14px;
        margin: 4px;
        border: none;
        background-color: #222;
        color: white;
        border-radius: 5px;
        cursor: pointer;
      }

      input[type="button"]:hover {
        background-color: #555;
      }
      .cardList {
        margin-top: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: center;
      }
      .animeCardContainer {
        width: 180px;
        border: 1px solid #000;
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        background-color: #000;
      }
      .animeCardImage img,
      .animeCardVideo video {
        width: 100%;
        height: 250px;
        object-fit: cover;
      }
      .animeCardInfo {
        padding: 10px;
        background-color: #000;
      }

      .textTitle {
        display: block;
        font-weight: bold;
        text-decoration: none;
        color: white;
        margin-bottom: 5px;
        transition: 0.3s;
      }

      .textTitle:hover {
        color: #ff3c3c;
        transition: 0.3s;
      }

      .animeCardInfo p {
        margin: 0;
        font-size: 14px;
        color: #555;
      }
      .genreBox {
        background-color: #111;
        border: 1px solid #333;
        padding: 15px;
        border-radius: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        margin-bottom: 20px;
      }

      .container {
        display: flex;
        justify-content: end;
      }

      .anime_info_container {
        display: none;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        z-index: 500000;
        position: fixed;
        background-color: rgba(0, 0, 0, 0.9);
      }

      .anime_info_wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 410px;
        background-color: rgba(255, 0, 0, 0.1);
        height: 410px;
        border-radius: 10px;
      }

      .anime_info {
        display: grid;
        grid-template-columns: 70px 70px 70px 70px 70px;
        grid-template-rows: 70px 70px 70px 70px 70px;
        grid-template-areas:
          "img  img title title title"
          "img  img genre genre genre"
          "img  img watch ep add"
          "desc desc desc desc desc"
          "desc desc desc desc desc";
        gap: 10px;
      }

      #anime_info_image_holder {
        background-color: black;
        grid-area: img;
        border: none;
        border-radius: 10px;
      }

      #anime_info_image_holder img {
        object-fit: cover;
        display: block;
        height: 100%;
        width: 100%;
        border-radius: 10px;
      }

      #anime_info_title_holder {
        grid-area: title;
        border: none;
        display: flex;
        color: white;
        background-color: black;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
      }

      #anime_info_genres_holder {
        grid-area: genre;
        border: none;
        display: flex;
        color: white;
        justify-content: center;
        background-color: black;
        align-items: center;
        border-radius: 10px;
      }
      #anime_info_addList {
        grid-area: add;
        display: flex;
        justify-content: center;
        background-color: black;
        align-items: center;
        border-radius: 10px;
      }

      #anime_info_addList img {
        width: 40px;
        cursor: pointer;
        transition: 0.3s;
      }
      #anime_info_addList img:hover {
        transform: scale(1.2);
        transition: 0.3s;
      }
      #anime_info_addList img:active {
        transform: scale(0.9);
        transition: 0.3s;
      }
      #anime_info_watchNow {
        grid-area: watch;
        border: none;
        background-color: black;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
      }

      #anime_info_watchNow img {
        width: 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
      }
      #anime_info_watchNow img:hover {
        transform: scale(1.4);
        transition: 0.3s;
      }
      #anime_info_watchNow img:active {
        transform: scale(0.9);
        transition: 0.1s;
      }

      #anime_info_episodes_holder {
        grid-area: ep;
        border: none;
        color: white;
        background-color: black;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
      }

      #anime_info_description_holder {
        grid-area: desc;
        color: white;
        border: none;
        background-color: black;
        overflow: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        padding: 10px;
      }
    </style>
  </head>
  <body>
      
    <div class="anime_info_container" id="animeInfoContainer">
      <div class="anime_info_wrapper">
        <div class="anime_info">
          <div id="anime_info_image_holder">
            <img src="resources/images/a1.jpeg" id="animeInfoImg" />
          </div>
          <div id="anime_info_title_holder"></div>
          <div id="anime_info_genres_holder"></div>
          <div id="anime_info_watchNow">
            <a>
              <img src="resources\icons\play.png" id="watchNow" />
            </a>
          </div>
          <div id="anime_info_addList">
            <img src="resources/icons/plus.png" id="plus" />
          </div>
          <div id="anime_info_episodes_holder">
            EP&nbsp;
            <p id="anime_info_episodes_number"></p>
          </div>
          <div id="anime_info_description_holder"></div>
        </div>
      </div>
    </div>

    <div class="container">
      <div class="home_wrapper">
        <a href="home.html" class="Home"><img src="resources/icons/arrow-small-left.png" class="homeBtn"></a>
      </div>
    </div>

    <div class="genreBox">
      <input type="button" id="action" value="Action" />
      <input type="button" id="drama" value="Drama" />
      <input type="button" id="fantasy" value="Fantasy" />
      <input type="button" id="adventure" value="Adventure" />
      <input type="button" id="superhero" value="Superhero" />
      <input type="button" id="supernatural" value="Supernatural" />
      <input type="button" id="darkFantasy" value="Dark Fantasy" />
      <input type="button" id="scifi" value="Sci-Fi" />
      <input type="button" id="comedy" value="Comedy" />
      <input type="button" id="horror" value="Horror" />
      <input type="button" id="mystery" value="Mystery" />
      <input type="button" id="psychological" value="Psychological" />
      <input type="button" id="sliceoflife" value="Slice of Life" />
      <input type="button" id="romance" value="Romance" />
      <input type="button" id="thriller" value="Thriller" />
      <input type="button" id="historical" value="Historical" />
    </div>

    <h1 style="color: white">FILTER RESULT</h1>
    <div class="cardList"></div>

    <script>
      var aInfoCon = document.getElementById("animeInfoContainer");
var searchName = document.getElementById("searchInput");
var search = document.getElementById("search");
var v = document.getElementById("watchPlatformBody");
var head = document.getElementById("header");
var hero_banner = document.getElementById("hero-banner");
var atext = document.getElementById("Atext");
var videoPlayer = document.getElementById("videoPlayer");
var cardList = document.querySelector(".cardList");
var animeInfoC = document.getElementById("animeInfoContainer");
var animeInfoTitleH = document.getElementById("anime_info_title_holder");
var animeInfoImageH = document.getElementById("animeInfoImg");
var animeInfoGenresH = document.getElementById("anime_info_genres_holder");
var animeInfoWatchH = document.getElementById("watchNow");
var animeInfoEpisodeH = document.getElementById("anime_info_episodes_number");
var animeInfoDescriptionH = document.getElementById(
  "anime_info_description_holder"
);

      var actionBtn = document.getElementById("action");
      var dramaBtn = document.getElementById("drama");
      var fantasyBtn = document.getElementById("fantasy");
      var adventureBtn = document.getElementById("adventure");
      var superheroBtn = document.getElementById("superhero");
      var supernaturalBtn = document.getElementById("supernatural");
      var darkFantasyBtn = document.getElementById("darkFantasy");
      var scifiBtn = document.getElementById("scifi");
      var comedyBtn = document.getElementById("comedy");
      var horrorBtn = document.getElementById("horror");
      var mysteryBtn = document.getElementById("mystery");
      var psychologicalBtn = document.getElementById("psychological");
      var sliceoflifeBtn = document.getElementById("sliceoflife");
      var romanceBtn = document.getElementById("romance");
      var thrillerBtn = document.getElementById("thriller");
      var historicalBtn = document.getElementById("historical");
      var animeData = [];
      fetch("animegetter.php")
          .then((res) => res.json())
          .then((animeList) => {
            animeData = animeList;
          })

          .catch((err) => console.error(err));

      function showAnimeCardByGenre(filter) {
            const cardList = document.querySelector(".cardList");
            cardList.innerHTML = "";

            for (var i = 0; i < animeData.length; i++) {
              if (animeData[i].genre.includes(filter)) {
                let CardContainer = document.createElement("div");
                CardContainer.className = "animeCardContainer";

                let CardImage = document.createElement("div");
                CardImage.className = "animeCardImage";

                let img = document.createElement("img");
                img.src = animeData[i].image;
                CardImage.appendChild(img);

                let CardVideo = document.createElement("div");
                CardVideo.className = "animeCardVideo";

                let vid = document.createElement("video");
                vid.style.display = "none";
                vid.src = animeData[i].video;
                vid.muted = true;
                vid.loop = true;
                CardVideo.appendChild(vid);

                let CardInfo = document.createElement("div");
                CardInfo.className = "animeCardInfo";
                ///////////////////////////////////////////////////////
                let title = document.createElement("p");
                title.classList = "textTitle";
                title.textContent = animeData[i].title;
                title.id = animeData[i].id;
                title.addEventListener("click", function () {
                  animeIdStorage = parseInt(this.id);
                  animeID = animeIdStorage - 1;
                  animeInfoC.style.display = "flex";

                  animeInfoTitleH.innerHTML = animeData[animeID].title;
                  animeInfoImageH.src = animeData[animeID].image;
                  animeInfoGenresH.innerHTML = animeData[animeID].genre;
                  animeInfoEpisodeH.innerText = animeData[animeID].episodes;
                  animeInfoDescriptionH.innerHTML =
                    animeData[animeID].description;
                  /////////////////////////////////////////////////////////////////////////
                  var addlist = document.getElementById("plus");
                  addlist.addEventListener("click", function () {
                    fetch("add_list.php", {
                      method: "POST",
                      headers: {
                        "Content-Type": "application/json",
                      },
                      body: JSON.stringify({
                        anime_id: animeID,
                      }),
                    })
                      .then((res) => res.json())
                      .then((data) => {
                        alert(data.message);
                      })
                      .catch((err) => console.error(err));
                  });
                  var play = document.getElementById("watchNow");
                  play.addEventListener("click", function () {
                    const animeId = animeData[animeID].id;
                    window.location.href = "watchplatform.php?id=" + animeId;
                  });
                  ///////////////////////////////////////////////////////////

                  animeInfoWatchH.addEventListener("click", function () {
                    cardList.style.display = "none";
                    aInfoCon.style.display = "none";
                    hero_banner.style.display = "none";
                    atext.style.display = "none";
                    head.style.display = "none";
                    v.style.display = "block";
                  });
                });

                let ep = document.createElement("p");
                ep.textContent = "Episode " + animeData[i].episodes;

                CardInfo.appendChild(title);
                CardInfo.appendChild(ep);

                CardContainer.addEventListener("mouseenter", function () {
                  img.style.display = "none";
                  vid.style.display = "block";
                  vid.play();
                });

                CardContainer.addEventListener("mouseleave", function () {
                  vid.pause();
                  vid.currentTime = 0;
                  vid.style.display = "none";
                  img.style.display = "block";
                });

                CardContainer.appendChild(CardVideo);
                CardContainer.appendChild(CardImage);
                CardContainer.appendChild(CardInfo);

                cardList.appendChild(CardContainer);
              }
            }
      }

      actionBtn.addEventListener("click", function () {
        showAnimeCardByGenre(actionBtn.value);
      });

      dramaBtn.addEventListener("click", function () {
        showAnimeCardByGenre(dramaBtn.value);
      });

      fantasyBtn.addEventListener("click", function () {
        showAnimeCardByGenre(fantasyBtn.value);
      });

      adventureBtn.addEventListener("click", function () {
        showAnimeCardByGenre(adventureBtn.value);
      });

      superheroBtn.addEventListener("click", function () {
        showAnimeCardByGenre(superheroBtn.value);
      });

      supernaturalBtn.addEventListener("click", function () {
        showAnimeCardByGenre(supernaturalBtn.value);
      });

      darkFantasyBtn.addEventListener("click", function () {
        showAnimeCardByGenre(darkFantasyBtn.value);
      });

      scifiBtn.addEventListener("click", function () {
        showAnimeCardByGenre(scifiBtn.value);
      });

      comedyBtn.addEventListener("click", function () {
        showAnimeCardByGenre(comedyBtn.value);
      });

      horrorBtn.addEventListener("click", function () {
        showAnimeCardByGenre(horrorBtn.value);
      });

      mysteryBtn.addEventListener("click", function () {
        showAnimeCardByGenre(mysteryBtn.value);
      });

      psychologicalBtn.addEventListener("click", function () {
        showAnimeCardByGenre(psychologicalBtn.value);
      });

      sliceoflifeBtn.addEventListener("click", function () {
        showAnimeCardByGenre(sliceoflifeBtn.value);
      });

      romanceBtn.addEventListener("click", function () {
        showAnimeCardByGenre(romanceBtn.value);
      });

      thrillerBtn.addEventListener("click", function () {
        showAnimeCardByGenre(thrillerBtn.value);
      });

      historicalBtn.addEventListener("click", function () {
        showAnimeCardByGenre(historicalBtn.value);
      });
      aInfoCon.addEventListener("click", function (e) {
  if (e.target === aInfoCon) {
    aInfoCon.style.display = "none";
  }
});
    </script>
    
  </body>
</html>
