<?php
include("../fungsi/koneksi.php");

$games = json_decode($_POST['games'], true);

if (empty($games)) {
    echo "No games data received.";
    exit;
}

$insert_query = "INSERT INTO gamelist (datatype, image, judul_sub_menu_games, provider, gameid, gamename, id_sub_menu_games_games, status_games) VALUES (?, ?, ?, ?, ?, ?, ?, 'Aktif')";
$insert_stmt = $koneksi->prepare($insert_query);

if (!$insert_stmt) {
    echo "Error preparing insert statement: " . $koneksi->error;
    exit;
}

$added_games = []; // Array untuk menyimpan game yang berhasil ditambahkan

foreach ($games as $game) {
    if ($game['datatype'] === 'SLOT') {
        $game['datatype'] = 'RNG';
    } elseif ($game['datatype'] === 'LIVE' || $game['datatype'] === 'CARD') {
        $game['datatype'] = 'LC';
    }

    $provider_code = $game['provider_code'];
    $query = "SELECT id_sub_menu_games FROM sub_menu_games WHERE provider_code = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("s", $provider_code);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    $id_sub_menu_games = $row ? $row['id_sub_menu_games'] : null;

    if ($id_sub_menu_games) {
        $check_query = "SELECT COUNT(*) FROM gamelist WHERE gameid = ? AND gamename = ?";
        $check_stmt = $koneksi->prepare($check_query);
        $check_stmt->bind_param("ss", $game['gameid'], $game['gamename']);
        $check_stmt->execute();
        $check_stmt->bind_result($count);
        $check_stmt->fetch();
        $check_stmt->close();

        if ($count == 0) {
            $insert_stmt->bind_param("ssssssi", $game['datatype'], $game['image'], $game['provider'], $game['provider'], $game['gameid'], $game['gamename'], $id_sub_menu_games);
            if ($insert_stmt->execute()) {
                $added_games[] = [
                    'gameid' => $game['gameid'],
                    'gamename' => $game['gamename'],
                    'provider' => $game['provider']
                ];
            }
        }
    }
}

$insert_stmt->close();
$koneksi->close();

// Tampilkan game yang berhasil ditambahkan
if (!empty($added_games)) {
    echo "Games successfully added:<br>";
    foreach ($added_games as $g) {
        echo "- {$g['gamename']} (ID: {$g['gameid']}, Provider: {$g['provider']})<br>";
    }
} else {
    echo "No new games were added.";
}






// include("../fungsi/koneksi.php");

// // Get the games data from POST
// $games = json_decode($_POST['games'], true);

// // Check if games data is received
// if (empty($games)) {
//     echo "No games data received.";
//     exit;
// }

// // Prepare statement for inserting data
// $insert_query = "INSERT INTO gamelist (datatype, image, judul_sub_menu_games, provider, gameid, gamename, id_sub_menu_games_games, status_games) VALUES (?, ?, ?, ?, ?, ?, ?, 'Aktif')";
// $insert_stmt = $koneksi->prepare($insert_query);

// if (!$insert_stmt) {
//     echo "Error preparing insert statement: " . $koneksi->error;
//     exit;
// }

// foreach ($games as $game) {
//     // Modify datatype based on conditions
//     if ($game['datatype'] === 'SLOT') {
//         $game['datatype'] = 'RNG';
//     } elseif ($game['datatype'] === 'LIVE' || $game['datatype'] === 'CARD') {
//         $game['datatype'] = 'LC';
//     }

//     // Get id_sub_menu_games from sub_menu_games table
//     $provider_code = $game['provider_code'];
//     $query = "SELECT id_sub_menu_games FROM sub_menu_games WHERE provider_code = ?";
//     $stmt = $koneksi->prepare($query);
//     $stmt->bind_param("s", $provider_code);
//     $stmt->execute();
//     $result = $stmt->get_result();
//     $row = $result->fetch_assoc();

//     $id_sub_menu_games = $row ? $row['id_sub_menu_games'] : null;

//     if ($id_sub_menu_games) {
//         // Check if gameid and gamename already exist in gamelist
//         $check_query = "SELECT COUNT(*) FROM gamelist WHERE gameid = ? AND gamename = ?";
//         $check_stmt = $koneksi->prepare($check_query);
//         $check_stmt->bind_param("ss", $game['gameid'], $game['gamename']);
//         $check_stmt->execute();
//         $check_stmt->bind_result($count);
//         $check_stmt->fetch();
//         $check_stmt->close();

//         if ($count == 0) {
//             // Bind parameters and execute the statement
//             $insert_stmt->bind_param("ssssssi", $game['datatype'], $game['image'], $game['provider'], $game['provider'], $game['gameid'], $game['gamename'], $id_sub_menu_games);
//             if (!$insert_stmt->execute()) {
//                 echo "Error executing insert: " . $insert_stmt->error;
//             }
//         } else {
//             echo "Game ID " . $game['gameid'] . " already exists. Skipping insertion.";
//         }
//     } else {
//         echo "No valid id_sub_menu_games found for provider code " . $provider_code . ".";
//     }
// }

// echo "All games processed.";
// $insert_stmt->close();
// $koneksi->close();
