<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Watch Platform</title>
    <link rel="stylesheet" href="main.css" />
    <link rel="icon" href="resources/images/wasp.png" type="image/png">
  </head>
  
  <body>
    <?php
        session_start();

        if (!isset($_GET['id'])) {
            die("No anime selected");
        }

        $animeId = intval($_GET['id']);

        require_once "db.php";

        $sql = "SELECT * FROM anime_property WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $animeId);
        $stmt->execute();
        $result = $stmt->get_result();

        $anime = $result->fetch_assoc();
        $anime['genre'] = json_decode($anime['genre'], true);
    ?>

    <script>
       
        const animeNotAvailable = "resources/images/Video_unavailable_Img_1.jpeg";
        
        const anime = <?= json_encode($anime); ?>;

        document.addEventListener("DOMContentLoaded", function(){
        var animeWatchEpisodesCollection = document.getElementById("episodesList");
        var animeWatchTitle = document.getElementById("animeTitle");
        var animeWatchCurrentEpisode = document.getElementById("currentEpisode");
        var animeWatchAnimeDesc = document.getElementById("animeDescription");
        var animeWatchGenre = document.getElementById("animeGenre");
        var animeWatchTotalEpisode = document.getElementById("totalEpisodes");
        var index = 0;

          for(let i = 0 ; i < anime.episodes; i++){
          let newDiv1 = document.createElement("div");
          newDiv1.classList = "episode-item";
          newDiv1.id = i + 1;
          newDiv1.addEventListener("click", function () {
          document.querySelectorAll(".episode-item").forEach(ep => {
          ep.classList.remove("active");
          });

          newDiv1.classList.add("active");
          });
          var newDiv2 = document.createElement("div");
          newDiv2.classList = "episode-number";
          var epLink = document.createElement("a");
          epLink.innerText = i + 1;

          newDiv2.appendChild(epLink);
          newDiv1.appendChild(newDiv2);
          animeWatchEpisodesCollection.appendChild(newDiv1);
          }
          
          if(anime.title == "Frieren"){
          videoPlayer.src = "./resources/videos/frieren.mp4";
          }else{
            videoPlayer.src = animeNotAvailable;
          }
        });
        
    </script>
    <div class="watchPlatformHomeContainer">
      <div class="watchPlatformHomeWrapper">
        <a href="home.html" class="watchPlatformHome"><img src="resources\icons\arrow-small-left.png" class="homeBtn"></a>
      </div>
    </div>
    <div id="watchPlatformBody">
    <div class="watchPlatformContainer">
          <div class="container">
          <div class="watch-layout">
              <div class="video-section">
                  <div class="video-container">
                      <video id="videoPlayer" class="video-player" src="" controls>
                      </video>
                  </div>
                  <!-- Anime Info -->
                  <div class="anime-info">
                      <h1 class="anime-title" id="animeTitle"><?= htmlspecialchars($anime['title']) ?></h1>
                      <p class="anime-description" id="animeDescription"><?= htmlspecialchars($anime['description']) ?></p>
                      <div class="anime-description-wrapper">
                          <div class="anime-description-wrapper">
                            <span class="anime-description-label">Genre</span>
                              <span class="anime-description-value" id="animeGenre"><?= implode(", ", $anime['genre']) ?></span>

                          </div>
                          <div class="anime-description-wrapper">
                              <span class="anime-description-label">Episode List</span>
                              <span class="anime-description-value" id="totalEpisodes"><?= htmlspecialchars($anime['episodes']) ?></span>
                          </div>
    
                      </div>
                  </div>
              </div>
              <div class="episodes-section">
                  <h2 class="episodes-header">Episodes</h2>
                  <div class="episodes-list" id="episodesList"></div>
              </div>
          </div>
      </div>
    </div>
  </div>
  </body>
</html>
