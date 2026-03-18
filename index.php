<?php
declare(strict_types=1);

require "Utils.php";
require "MusicFile.php";
require "vendor/autoload.php";

try {
    session_start();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (Utils::getFolderSize("./.tmp") > Utils::toBytesNumber("1G")) {
            Utils::clearTmp();
        }

        if (isset($_POST['url'])) {
            //yt play
            
        } elseif (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
            Utils::uploadFile("./.tmp/". $_FILES['file']['name']);
        } else {
            header("Location: 500.php?err=\"POST not successful\"");
        }
    }

    if (isset($_SESSION['name'])) {
        $musicFile = new MusicFile($_SESSION['name']);
    }
} catch (\Throwable $th) {
    echo $th->getMessage();
    exit();
}

?>

<!DOCTYPE html>
<html class="light" lang="it">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Willy's Media Player V2</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#7C3AED",
                        "background-light": "#FDFCFE",
                        "background-dark": "#0F0C1D",
                    },
                    fontFamily: {
                        display: ["Plus Jakarta Sans", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "1.5rem",
                        "large": "2rem",
                    },
                },
            },
        };
    </script>
    <style type="text/tailwindcss">
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(124, 58, 237, 0.2);
            border-radius: 10px;
        }
        .playback-slider {
            appearance: none;
            -webkit-appearance: none;
            width: 100%;
            height: 4px;
            background: rgba(124, 58, 237, 0.2);
            border-radius: 2px;
            outline: none;
        }
        .playback-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 12px;
            height: 12px;
            background: #7C3AED;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s;
        }
        .playback-slider::-webkit-slider-thumb:hover {
            transform: scale(1.2);
        }
        .floating-player {
            width: calc(100% - 2rem);
            max-width: 1000px;
        }
    </style>
</head>

<body
    class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex flex-col transition-colors duration-300">
    <div class="flex-1 w-full max-w-7xl mx-auto flex flex-col md:flex-row gap-8 p-4 md:p-10 mb-32">
        <main
            class="flex-1 bg-purple-100/50 dark:bg-indigo-950/30 border-4 border-primary/20 dark:border-primary/10 rounded-large p-10 flex flex-col overflow-hidden">
            <header class="mb-10 text-center md:text-left">
                <h1 class="text-4xl font-bold text-primary mb-2">Music Source</h1>
                <p class="text-slate-500 dark:text-slate-400 font-medium text-lg">Choose how you want to listen today
                </p>
            </header>
            <div class="flex-1 flex flex-col gap-10">
                <section class="space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 px-2">Local
                        Library</h3>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post" enctype="multipart/form-data">
                            <label for="file">
                                <div class="w-full group relative overflow-hidden bg-white dark:bg-white/5 border-2 border-dashed border-primary/30 hover:border-primary hover:bg-primary/5 transition-all p-8 rounded-3xl flex flex-col items-center justify-center gap-4 cursor-pointer">
                                    <div
                                        class="w-16 h-16 rounded-2xl bg-primary/10 text-primary flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <span class="material-symbols-outlined text-3xl">folder_open</span>
                                    </div>
                                    <div class="text-center">
                                        <span class="text-lg font-bold text-slate-800 dark:text-slate-100 block mb-0.5">Select a File</span>
                                        <span class="text-sm text-slate-500 dark:text-slate-400">Select music from your computer</span>
                                    </div>
                                </div>
                            </label>
                            <input id="file" name="file" type="file" style="display: none;">
                            <input type="submit" id="submitFile" style="display: none;">
                    </form>
                </section>
                <section class="space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 px-2">
                        Streaming Source</h3>
                    <div class="relative flex items-center group">
                        <div class="absolute left-5 text-primary">
                            <span class="material-symbols-outlined">link</span>
                        </div>
                        <input
                            class="w-full pl-14 pr-16 py-6 bg-white dark:bg-white/5 border-2 border-primary/10 focus:border-primary focus:ring-0 rounded-3xl text-lg font-medium transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600"
                            placeholder="Paste YouTube Music URL or Playlist" type="text" />
                        <button
                            class="absolute right-3 w-12 h-12 bg-primary text-white rounded-2xl flex items-center justify-center shadow-lg shadow-primary/30 hover:scale-105 active:scale-95 transition-all">
                            <span class="material-symbols-outlined">add</span>
                        </button>
                    </div>
                    <p class="text-xs text-slate-400 dark:text-slate-500 px-4 text-center">Supports individual tracks,
                        albums, or public playlists</p>
                </section>
                <section class="flex-1 overflow-hidden flex flex-col">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 px-2 mb-4">
                        Recent Sources</h3>
                    <div class="overflow-y-auto custom-scrollbar space-y-3 pr-2">
                        <div
                            class="flex items-center gap-4 p-4 bg-white/40 dark:bg-white/5 rounded-2xl border border-transparent hover:border-primary/20 cursor-pointer transition-all">
                            <div
                                class="w-12 h-12 rounded-xl bg-purple-200 dark:bg-primary/20 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">auto_stories</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-800 dark:text-slate-200">My Chill Mix</h4>
                                <p class="text-sm text-slate-500">YouTube Playlist</p>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">arrow_forward_ios</span>
                        </div>
                        <div
                            class="flex items-center gap-4 p-4 bg-white/40 dark:bg-white/5 rounded-2xl border border-transparent hover:border-primary/20 cursor-pointer transition-all">
                            <div
                                class="w-12 h-12 rounded-xl bg-purple-200 dark:bg-primary/20 text-primary flex items-center justify-center">
                                <span class="material-symbols-outlined">folder</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-800 dark:text-slate-200">Downloads/Albums/2024</h4>
                                <p class="text-sm text-slate-500">Local Folder</p>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">arrow_forward_ios</span>
                        </div>
                    </div>
                </section>
            </div>
        </main>
        <aside
            class="w-full md:w-96 bg-purple-100/50 dark:bg-indigo-950/30 border-4 border-primary/20 dark:border-primary/10 rounded-large p-8 flex flex-col overflow-hidden">
            <header class="mb-8">
                <h2 class="text-2xl font-bold text-primary mb-1">Device Selection</h2>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Manage playback</p>
            </header>
            <div class="flex-1 overflow-y-auto custom-scrollbar pr-2 space-y-4">
                <div class="p-5 bg-white dark:bg-white/5 border-2 border-primary rounded-2xl shadow-sm">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center">
                            <span class="material-symbols-outlined">headphones</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-slate-800 dark:text-slate-200">WH-1000XM4</h4>
                            <div class="flex items-center gap-1.5 text-sm text-green-500 font-semibold">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                Connected
                            </div>
                        </div>
                        <button class="text-primary hover:bg-primary/10 p-2 rounded-full transition-colors">
                            <span class="material-symbols-outlined">settings</span>
                        </button>
                    </div>
                    <div class="h-1.5 w-full bg-slate-100 dark:bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full bg-primary w-[82%]"></div>
                    </div>
                    <div class="flex justify-between mt-2 text-xs text-slate-400 font-medium">
                        <span>Volume: 82%</span>
                        <span>Battery: 60%</span>
                    </div>
                </div>
                <div
                    class="p-5 bg-white/50 dark:bg-white/5 border border-transparent hover:border-primary/20 rounded-2xl transition-all group cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-purple-200 dark:bg-primary/20 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                            <span class="material-symbols-outlined">tv</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-slate-800 dark:text-slate-200">Living Room TV</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Available on network</p>
                        </div>
                    </div>
                </div>
                <div
                    class="p-5 bg-white/50 dark:bg-white/5 border border-transparent hover:border-primary/20 rounded-2xl transition-all group cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-purple-200 dark:bg-primary/20 text-primary flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                            <span class="material-symbols-outlined">speaker</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-slate-800 dark:text-slate-200">Sonos One</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Offline</p>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="mt-8">
                <button
                    class="w-full py-4 bg-primary text-white font-bold rounded-2xl shadow-lg shadow-primary/30 hover:shadow-xl hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">add</span>
                    Add New Device
                </button>
                <div class="mt-4 flex justify-center">
                    <button
                        class="text-slate-500 hover:text-primary transition-colors flex items-center gap-2 text-sm font-semibold"
                        onclick="toggleDarkMode()">
                        <span class="material-symbols-outlined" id="theme-icon">dark_mode</span>
                        <span id="theme-text">Dark Mode</span>
                    </button>
                </div>
            </footer>
        </aside>
    </div>
    <div class="fixed bottom-6 left-0 right-0 z-50 px-4">
        <div
            class="floating-player mx-auto bg-white/90 dark:bg-background-dark/95 backdrop-blur-2xl border border-primary/20 dark:border-primary/10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(124,58,237,0.15)] p-4 flex flex-col md:flex-row items-center gap-4 md:gap-8 transition-all duration-300">
            <div class="flex items-center gap-4 w-full md:w-72 min-w-0">
                <div class="w-16 h-16 rounded-3xl bg-primary flex-shrink-0 flex items-center justify-center text-white shadow-lg shadow-primary/30 overflow-hidden relative group">
                    <?php
                        if (isset($musicFile)) {
                            if ($musicFile->hasCover()) {
                                $cover = $musicFile->getCoverArtPath();
                                echo "<img src=\"$cover\">";
                            } else {
                                echo "<span class=\"material-symbols-outlined text-2xl\">music_note</span>";
                            }
                        } else {
                            echo "<span class=\"material-symbols-outlined text-2xl\">music_note</span>";
                        }
                    ?>
                </div>
                <div class="min-w-0 overflow-hidden">
                    <h4 class="font-bold text-slate-900 dark:text-white truncate text-lg">
                        <?php 
                        if (isset($musicFile)) {
                            echo $musicFile->getTitle();
                        }
                        ?>
                    </h4>
                    <p class="text-sm text-slate-500 dark:text-slate-400 truncate font-medium">
                        <?php
                        if (isset($musicFile)) {
                            echo $musicFile->getArtist();
                        }
                        ?>
                    </p>
                </div>
                <button class="ml-auto md:hidden text-primary">
                    <span class="material-symbols-outlined">favorite_border</span>
                </button>
            </div>
            <div class="flex-1 w-full flex flex-col items-center gap-3">
                <div class="flex items-center gap-6">
                    <button class="text-slate-400 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-xl">shuffle</span>
                    </button>
                    <button id="prevBTN" class="text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-2xl">skip_previous</span>
                    </button>
                    <button id="playBTN" class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center hover:scale-110 active:scale-95 transition-all shadow-lg shadow-primary/40">
                        <span class="material-symbols-outlined text-3xl">play_arrow</span>
                    </button>
                    <button id="nextBTN" class="text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-2xl">skip_next</span>
                    </button>
                    <button class="text-slate-400 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-xl">repeat</span>
                    </button>
                </div>
                <div class="w-full flex items-center gap-4 px-2">
                    <audio src="<?php if (isset($musicFile)) { echo $musicFile->getMusicPath(); } ?>" id="audioplayer"></audio>
                    <span id="currentTime" class="text-[10px] font-bold text-slate-400 w-8 text-right">00:00</span>
                    <div class="relative flex-1 group h-4 flex items-center cursor-pointer">
                        <input id="timeline" class="playback-slider" max="<?php if (isset($musicFile)) { echo $musicFile->getDuration(); } ?>" type="range" value="0" />
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 w-8"><?php if (isset($musicFile)) { echo $musicFile->getReadbleDuration(); } ?></span>
                </div>
            </div>
            <div class="hidden md:flex items-center gap-6 w-72 justify-end">
                <button class="text-slate-400 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined">lyrics</span>
                </button>
                <button class="text-slate-400 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined">favorite_border</span>
                </button>
                <div class="flex items-center gap-3 group">
                    <span id="volumeBTN" class="material-symbols-outlined text-slate-500 text-xl cursor-pointer">volume_up</span>
                    <input id="volumeSlider" class="playback-slider w-24" max="100" type="range" value="0" />
                </div>
            </div>
        </div>
    </div>
    <script src="scripts/openMusic.js"></script>
    <script src="scripts/audioControl.js"></script>
    <script>
        window.onload = initVolume();

        function toggleDarkMode() {
            const html = document.documentElement;
            const icon = document.getElementById("theme-icon");
            const text = document.getElementById("theme-text");
            if (html.classList.contains("dark")) {
                html.classList.remove("dark");
                icon.textContent = "dark_mode";
                text.textContent = "Dark Mode";
            } else {
                html.classList.add("dark");
                icon.textContent = "light_mode";
                text.textContent = "Light Mode";
            }
        }
        if (
            window.matchMedia &&
            window.matchMedia("(prefers-color-scheme: dark)").matches
        ) {
            document.documentElement.classList.add("dark");
            const icon = document.getElementById("theme-icon");
            const text = document.getElementById("theme-text");
            if (icon) icon.textContent = "light_mode";
            if (text) text.textContent = "Light Mode";
        }
    </script>

</body>

</html>