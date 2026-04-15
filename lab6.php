<?php
// Function to clean text and remove stopwords
function cleanMyText($text) {
    $stopWords = ['the', 'and', 'or', 'a', 'an', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by', 'is', 'can', 'be', 'may', 'as', 'such', 'while'];
    
    // Remove special characters and punctuation
    $clean = preg_replace('/[^a-z\s]/i', '', $text);
    
    // Split into words and filter
    $words = explode(" ", strtolower($clean));
    
    return array_filter($words, function($w) use ($stopWords) {
        return strlen($w) > 2 && !in_array($w, $stopWords);
    });
}

// Read the text file
$file = "Truth and Lies.txt";
$content = file_exists($file) ? file_get_contents($file) : "File not found.";

// Process unique words
$filtered = cleanMyText($content);
$counts = array_count_values($filtered);
arsort($counts); // Sort by frequency
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab 6 - Basic PHP</title>
    <style>
        body { font-family: "Times New Roman", serif; text-align: center; }
        
        /* Requirement 2: Styled box in middle */
        .file-box {
            border: 1px solid black;
            width: 80%;
            margin: 0 auto;
            padding: 15px;
            text-align: left;
        }

        /* Requirement 3: Table for words */
        .word-table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        .word-table th, .word-table td {
            border: 1px solid black;
            padding: 5px;
        }

        /* Requirement 4: Bar chart styling */
        .chart-table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }
        .bar {
            background-color: #c2d69b; /* Green color from sample */
            border: 1px solid black;
            height: 25px;
            text-align: center;
            font-weight: bold;
            display: block;
            margin-bottom: -1px; /* To make them stick together */
        }
    </style>
</head>
<body>

    <h3>File Content</h3>
    <div class="file-box">
        <?php echo $content; ?>
    </div>

    <h3>List of unique words</h3>
    <table class="word-table">
        <tr>
            <th>Word</th>
            <th>Occurrence</th>
        </tr>
        <?php foreach ($counts as $word => $num): ?>
        <tr>
            <td><?php echo ucfirst($word); ?></td>
            <td><?php echo $num; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Top 5 Words</h3>
    <table class="chart-table">
        <?php 
        $top5 = array_slice($counts, 0, 5);
        $max = reset($top5);
        
        foreach ($top5 as $word => $num): 
            $width = ($num / $max) * 100;
        ?>
        <tr>
            <td style="padding: 0;">
                <div class="bar" style="width: <?php echo $width; ?>%;">
                    <?php echo ucfirst($word) . " ($num times)"; ?>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
