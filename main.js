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
var animeInfoDescriptionH = document.getElementById("anime_info_description_holder");

var animeIdStorage;
var animeData;
//ito para sa card
function previewAnimeCard() {
  fetch("animegetter.php")
    .then((res) => res.json())
    .then((animeList) => {
      animeData = animeList;
      for (let i = 0; i < animeList.length; i++) {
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

        let title = document.createElement("p");
        title.textContent = animeData[i].title;
        title.className = "cardListTitle";
        title.id = animeData[i].id;

        title.addEventListener("click", function () {
          animeIdStorage = parseInt(this.id);
          animeID = animeIdStorage - 1;
          animeInfoC.style.display = "flex";

          animeInfoTitleH.innerHTML = animeData[animeID].title;
          animeInfoImageH.src = animeData[animeID].image;
          animeInfoGenresH.innerHTML = animeData[animeID].genre;
          animeInfoEpisodeH.innerText = animeData[animeID].episodes;
          animeInfoDescriptionH.innerHTML = animeData[animeID].description;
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
        ep.className = "cardListEp";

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
        CardContainer.addEventListener("click", function () {
          console.log("Clicked on anime ID: " + animeData[i].id);
  animeID = i;  // ← directly use i from the loop
  animeInfoC.style.display = "flex";

  animeInfoTitleH.innerHTML = animeData[animeID].title;
  animeInfoImageH.src = animeData[animeID].image;
  animeInfoGenresH.innerHTML = animeData[animeID].genre;
  animeInfoEpisodeH.innerText = animeData[animeID].episodes;
  animeInfoDescriptionH.innerHTML = animeData[animeID].description;

  var addlist = document.getElementById("plus");
  addlist.addEventListener("click", function () {
    fetch("add_list.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ anime_id: animeID }),
    })
      .then((res) => res.json())
      .then((data) => { alert(data.message); })
      .catch((err) => console.error(err));
  });

  var play = document.getElementById("watchNow");
  play.addEventListener("click", function () {
    const animeId = animeData[animeID].id;
    window.location.href = "watchplatform.php?id=" + animeId;
  });

  animeInfoWatchH.addEventListener("click", function () {
    cardList.style.display = "none";
    aInfoCon.style.display = "none";
    hero_banner.style.display = "none";
    atext.style.display = "none";
    head.style.display = "none";
    v.style.display = "block";
  });
});

        CardContainer.appendChild(CardVideo);
        CardContainer.appendChild(CardImage);
        CardContainer.appendChild(CardInfo);

        cardList.appendChild(CardContainer);
      }
      function searchAnime() {
        var nameToBeSearch = searchName.value.toLowerCase().trim();
        var searchContainer = document.getElementById("searchResultArea");
        searchContainer.innerHTML = "";
        if (!nameToBeSearch) {
          searchContainer.style.display = "none";
          return;
        }
        searchContainer.style.display = "flex";
        for (let i = 0; i < animeList.length; i++) {
          if (animeList[i].title.toLowerCase().includes(nameToBeSearch)) {
            var item = document.createElement("div");
            item.className = "searchItem";

            var newTitle = document.createElement("a");
            newTitle.href = "watchPlatform.php?id=" + animeList[i].id;
            newTitle.textContent = animeList[i].title;
            newTitle.className = "searchTitle";

            item.appendChild(newTitle);
            searchContainer.appendChild(item);
          }
        }
      }
      searchName.addEventListener("input", searchAnime);
    })
    .catch((err) => console.error(err));
  ///////////////////////////////////////////////////
}

//itooooo para responsive
aInfoCon.addEventListener("click", function (e) {
  if (e.target === aInfoCon) {
    aInfoCon.style.display = "none";
  }
});
previewAnimeCard();
///////////////////////////////////////////////
