<?php

/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

if (!function_exists("exam_print_e")) {

    function exam_print_e($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            "UTF-8"
        );
    }
}

if (!function_exists("exam_print_answer_value")) {

    function exam_print_answer_value(
        $item,
        $field = "answers"
    ) {

        return isset($item->$field)
            ? (string) $item->$field
            : "";
    }
}


/*
|--------------------------------------------------------------------------
| MODE
|--------------------------------------------------------------------------
*/

$isPdf = !empty($is_pdf);

?>
<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="utf-8">

<?php if (!$isPdf) { ?>

<meta
    name="viewport"
    content="width=device-width, initial-scale=1"
>

<?php } ?>

<title>
<?php

echo defined("APP_NAME")
    ? exam_print_e(APP_NAME) . " | "
    : "";

?>Hasil Assessment
</title>


<?php
/*
|--------------------------------------------------------------------------
| CSS APLIKASI
|--------------------------------------------------------------------------
|
| JANGAN load Bootstrap / AdminLTE ketika mPDF.
|
*/
?>

<?php if (!$isPdf) { ?>

<?php include "includes/include_js_css.php"; ?>

<?php } ?>


<style>

/*
|--------------------------------------------------------------------------
| PAGE
|--------------------------------------------------------------------------
*/

@page {

    size: A4 portrait;

    margin:
        15mm
        15mm
        17mm
        15mm;
}


/*
|--------------------------------------------------------------------------
| GLOBAL
|--------------------------------------------------------------------------
*/

html,
body {

    margin: 0;

    padding: 0;
}


body {

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    font-size: 10pt;

    line-height: 1.45;

    color: #253241;

    <?php if (!$isPdf) { ?>

    background: #f3f6fa;

    <?php } else { ?>

    background: #ffffff;

    <?php } ?>
}


/*
|--------------------------------------------------------------------------
| SHEET
|--------------------------------------------------------------------------
*/

.sheet {

    width: 100%;

    margin: 0;

    padding: 0;

    background: #ffffff;
}


<?php if (!$isPdf) { ?>

.sheet {

    max-width: 210mm;

    margin: 20px auto;

    padding: 16mm 15mm;

    box-shadow:
        0 3px 22px
        rgba(20, 40, 60, 0.12);
}

<?php } ?>


/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

.page-head {

    padding-bottom: 12px;

    border-bottom:
        2px solid #1598d4;

    margin-bottom: 16px;
}


.page-head h1 {

    margin:
        0
        0
        3px
        0;

    font-size: 18pt;

    line-height: 1.25;

    color: #127bad;
}


.page-head .subtitle {

    color: #596779;

    font-size: 9pt;
}


/*
|--------------------------------------------------------------------------
| SECTION
|--------------------------------------------------------------------------
*/

.section-title {

    margin:
        20px
        0
        10px
        0;

    font-size: 12pt;

    color: #174767;

    border-bottom:
        1px solid #cbddea;

    padding-bottom: 5px;
}


/*
|--------------------------------------------------------------------------
| META
|--------------------------------------------------------------------------
*/

.meta {

    width: 100%;

    border-collapse: collapse;
}


.meta th,
.meta td {

    padding:
        6px
        9px;

    border-bottom:
        1px solid #e5edf4;

    text-align: left;

    vertical-align: top;
}


.meta th {

    width: 30%;

    background: #f5f9fc;

    font-weight: bold;
}


/*
|--------------------------------------------------------------------------
| GUIDE
|--------------------------------------------------------------------------
*/

.guide {

    margin:
        13px
        0
        0
        0;

    padding:
        10px
        12px;

    background: #f5f9fc;

    border-left:
        3px solid #1598d4;
}


.guide-label {

    font-weight: bold;

    margin-bottom: 6px;
}


/*
|--------------------------------------------------------------------------
| QUESTION
|--------------------------------------------------------------------------
*/

.question {

    margin:
        0
        0
        16px
        0;

    padding:
        0
        0
        13px
        0;

    border-bottom:
        1px solid #dce6ee;
}


.question-head {

    font-weight: bold;

    color: #134b70;

    margin-bottom: 8px;
}


.question-number {

    font-weight: bold;

    margin-right: 5px;
}


/*
|--------------------------------------------------------------------------
| CONTENT
|--------------------------------------------------------------------------
*/

.question-content,
.answer-content,
.guide-content {

    width: 100%;
}


.question-content p,
.answer-content p,
.guide-content p {

    margin:
        0
        0
        7px
        0;
}


/*
|--------------------------------------------------------------------------
| IMAGE
|--------------------------------------------------------------------------
|
| Jangan menggunakan width 100vw / height 100vh.
|
*/

.question-content img,
.answer-content img,
.guide-content img {

    max-width: 170mm;

    height: auto;
}


/*
|--------------------------------------------------------------------------
| TABLE
|--------------------------------------------------------------------------
*/

.question-content table,
.answer-content table,
.guide-content table {

    width: 100%;

    border-collapse: collapse;

    margin:
        8px
        0;

    font-size: 8.5pt;
}


.question-content td,
.question-content th,

.answer-content td,
.answer-content th,

.guide-content td,
.guide-content th {

    border:
        1px solid #cbd5df;

    padding:
        4px
        6px;

    vertical-align: top;
}


.question-content th,
.answer-content th,
.guide-content th {

    background: #eef5fa;
}


/*
|--------------------------------------------------------------------------
| CHOICES
|--------------------------------------------------------------------------
*/

.choices {

    margin:
        10px
        0
        0
        0;

    padding: 0;

    list-style: none;
}


.choice {

    display: block;

    padding:
        6px
        9px;

    margin:
        4px
        0;

    border:
        1px solid #dae5ed;
}


.choice.selected {

    border-color: #2385d1;

    background: #f0f7ff;
}


.choice.correct {

    border-color: #2ba270;

    background: #eefbf4;
}


.choice.selected.wrong {

    border-color: #cf5a5a;

    background: #fff3f3;
}


.choice-mark {

    font-size: 8pt;

    font-weight: bold;

    margin-left: 8px;
}


/*
|--------------------------------------------------------------------------
| ANSWER
|--------------------------------------------------------------------------
*/

.answer-label {

    margin:
        10px
        0
        5px
        0;

    font-weight: bold;

    color: #174767;
}


.answer-content {

    padding:
        8px
        10px;

    border:
        1px solid #dce6ee;

    margin-bottom: 5px;
}


.answer-content.plain {

    white-space: pre-wrap;
}


/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/

.status {

    margin-left: 8px;

    font-size: 8pt;

    font-weight: bold;
}


.status.ok {

    color: #16865c;
}


.status.bad {

    color: #bf4040;
}


/*
|--------------------------------------------------------------------------
| ACTION
|--------------------------------------------------------------------------
*/

.actions {

    max-width: 210mm;

    margin:
        12px
        auto;

    text-align: right;
}


.actions button {

    padding:
        9px
        15px;

    border: 0;

    background: #138cc5;

    color: #ffffff;

    cursor: pointer;
}


<?php if ($isPdf) { ?>

/*
|--------------------------------------------------------------------------
| PDF ONLY
|--------------------------------------------------------------------------
*/

.actions {

    display: none;
}

<?php } ?>


<?php if (!$isPdf) { ?>

@media print {

    html,
    body {

        background: #ffffff !important;
    }


    .sheet {

        max-width: none;

        width: auto;

        padding: 0;

        margin: 0;

        box-shadow: none;
    }


    .actions {

        display: none !important;
    }


    a {

        color: inherit;

        text-decoration: none;
    }
}

<?php } ?>

</style>

</head>


<body>


<?php
/*
|--------------------------------------------------------------------------
| PRINT BUTTON
|--------------------------------------------------------------------------
*/
?>

<?php if (!$isPdf) { ?>

<div class="actions">

    <button
        type="button"
        onclick="window.print()"
    >
        Cetak / Simpan PDF
    </button>

</div>

<?php } ?>


<main class="sheet">


<?php if (isset($request) && $request) { ?>


    <!-- ================================================================
         HEADER
         ================================================================ -->

    <div class="page-head">

        <h1>

            <?php

            echo exam_print_e(
                isset($request->examTitle)
                    ? $request->examTitle
                    : "Hasil Assessment"
            );

            ?>

        </h1>


        <div class="subtitle">

            Hasil pengerjaan assessment

        </div>

    </div>


    <!-- ================================================================
         PESERTA
         ================================================================ -->

    <h2 class="section-title">

        Informasi Peserta

    </h2>


    <table class="meta">

        <tbody>


        <tr>

            <th>
                Nama Peserta
            </th>

            <td>

                <?php

                echo exam_print_e(
                    isset($taken->employee_name)
                        ? $taken->employee_name
                        : ""
                );

                ?>


                <?php if (!empty($taken->username)) { ?>

                    (
                    <?php
                    echo exam_print_e(
                        $taken->username
                    );
                    ?>
                    )

                <?php } ?>

            </td>

        </tr>


        <tr>

            <th>
                Assessment Room
            </th>

            <td>

                <?php

                echo exam_print_e(
                    isset($request->classNm)
                        ? $request->classNm
                        : ""
                );

                ?>

            </td>

        </tr>


        <tr>

            <th>
                Judul Exam
            </th>

            <td>

                <?php

                echo exam_print_e(
                    isset($request->examTitle)
                        ? $request->examTitle
                        : ""
                );

                ?>

            </td>

        </tr>


        <tr>

            <th>
                Waktu Response
            </th>

            <td>

                <?php

                if (
                    !empty($taken->responseDt) &&
                    strtotime($taken->responseDt) !== false
                ) {

                    echo exam_print_e(
                        date(
                            "d M Y H:i",
                            strtotime($taken->responseDt)
                        )
                    );

                } else {

                    echo "-";
                }

                ?>

            </td>

        </tr>


        <tr>

            <th>
                No. Urut
            </th>

            <td>

                #

                <?php

                echo exam_print_e(
                    isset($taken->responseID)
                        ? $taken->responseID
                        : ""
                );

                ?>

            </td>

        </tr>


        </tbody>

    </table>


    <!-- ================================================================
         GUIDE
         ================================================================ -->

    <?php if (!empty($request->description2)) { ?>

        <div class="guide">

            <div class="guide-label">

                Panduan Pengerjaan

            </div>

            <div class="guide-content">

                <?php
                echo $request->description2;
                ?>

            </div>

        </div>

    <?php } ?>


    <!-- ================================================================
         QUESTIONS
         ================================================================ -->

    <h2 class="section-title">

        Pertanyaan dan Jawaban

    </h2>


    <?php if (empty($detail)) { ?>

        <p>
            Tidak ada pertanyaan ditemukan.
        </p>

    <?php } ?>


    <?php

    foreach ((array) $detail as $index => $det) {


        /*
        |--------------------------------------------------------------------------
        | TYPE
        |--------------------------------------------------------------------------
        */

        $type = isset($det->questionTypeID)
            ? (int) $det->questionTypeID
            : 0;


        /*
        |--------------------------------------------------------------------------
        | QUESTION ID
        |--------------------------------------------------------------------------
        */

        $questionID = isset($det->questionID)
            ? $det->questionID
            : null;


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        $responses = (
            $questionID !== null &&
            isset($answers[$questionID])
        )
            ? (array) $answers[$questionID]
            : array();


        /*
        |--------------------------------------------------------------------------
        | CHOICES
        |--------------------------------------------------------------------------
        */

        $choices = (
            isset($det->answers) &&
            is_array($det->answers)
        )
            ? $det->answers
            : array();


        /*
        |--------------------------------------------------------------------------
        | SELECTED
        |--------------------------------------------------------------------------
        */

        $selected = array();

        foreach ($responses as $response) {

            if (isset($response->answers)) {

                $selected[
                    (string) $response->answers
                ] = true;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | ANSWER KEY
        |--------------------------------------------------------------------------
        */

        $keys = array();

        foreach ($choices as $choice) {

            if (!empty($choice->isRightAnswer)) {

                $keys[
                    (string) $choice->answerID
                ] = true;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | GRADED
        |--------------------------------------------------------------------------
        */

        $graded =
            $type === 1 &&
            (
                (
                    isset($det->jml_right) &&
                    (int) $det->jml_right > 0
                )
                ||
                !empty($keys)
            );


        /*
        |--------------------------------------------------------------------------
        | CORRECT
        |--------------------------------------------------------------------------
        */

        $correct =
            $graded &&
            !empty($keys) &&
            count($selected) === count($keys) &&
            !array_diff_key(
                $selected,
                $keys
            );

    ?>


    <div
        class="question"
        id="question-<?php echo exam_print_e($questionID); ?>"
    >


        <!-- ============================================================
             QUESTION HEADER
             ============================================================ -->

        <div class="question-head">

            <span class="question-number">

                <?php echo ((int) $index + 1); ?>.

            </span>

            Pertanyaan


            <?php if ($graded && !empty($keys)) { ?>


                <span
                    class="status <?php echo $correct ? "ok" : "bad"; ?>"
                >

                    <?php

                    echo $correct
                        ? "Correct"
                        : "Wrong";

                    ?>

                </span>


            <?php } ?>


        </div>


        <!-- ============================================================
             QUESTION CONTENT
             ============================================================ -->

        <div class="question-content">

            <?php

            echo isset($det->questionText)
                ? $det->questionText
                : "";

            ?>

        </div>


        <?php
        /*
        |--------------------------------------------------------------------------
        | TYPE 1
        | Multiple Choice
        |--------------------------------------------------------------------------
        */
        ?>

        <?php if ($type === 1 && !empty($choices)) { ?>


            <div class="choices">


                <?php foreach ($choices as $choice) {


                    $id = (string) $choice->answerID;


                    $isSelected =
                        isset($selected[$id]);


                    $isKey =
                        isset($keys[$id]);


                    $class = "choice";


                    if ($isSelected) {

                        $class .= " selected";
                    }


                    if ($isKey) {

                        $class .= " correct";
                    }


                    if (
                        $isSelected &&
                        !empty($keys) &&
                        !$isKey
                    ) {

                        $class .= " wrong";
                    }


                ?>


                    <div class="<?php echo $class; ?>">


                        <?php if ($isSelected || $isKey) { ?>


                            <span class="choice-mark">


                                <?php


                                if (
                                    $isSelected &&
                                    $isKey
                                ) {

                                    echo "Dipilih - Benar";

                                } elseif (
                                    $isSelected &&
                                    !empty($keys)
                                ) {

                                    echo "Dipilih - Salah";

                                } elseif ($isSelected) {

                                    echo "Dipilih";

                                } else {

                                    echo "Jawaban benar";
                                }


                                ?>


                            </span>


                        <?php } ?>


                        <?php

                        echo isset($choice->answerText)
                            ? $choice->answerText
                            : "";

                        ?>


                    </div>


                <?php } ?>


            </div>


        <?php

        /*
        |--------------------------------------------------------------------------
        | TYPE 4 / TYPE 7
        |--------------------------------------------------------------------------
        */

        } elseif (
            ($type === 4 || $type === 7) &&
            !empty($choices)
        ) {

        ?>


            <div class="answer-label">

                Urutan Jawaban

            </div>


            <div class="answer-content">


                <table>


                    <thead>

                    <tr>

                        <th width="14%">
                            Urutan
                        </th>

                        <th width="49%">
                            Nama Dokumen
                        </th>

                        <th width="37%">
                            Alasan
                        </th>

                    </tr>

                    </thead>


                    <tbody>


                    <?php foreach ($choices as $choice) {


                        $matching = null;


                        foreach ($responses as $response) {


                            if (
                                isset($response->answerID) &&
                                (string) $response->answerID ===
                                (string) $choice->answerID
                            ) {

                                $matching = $response;

                                break;
                            }
                        }


                        $display =
                            isset($choice->answerText)
                                ? (string) $choice->answerText
                                : "";


                        /*
                        |--------------------------------------------------------------------------
                        | TYPE 7 GENDER
                        |--------------------------------------------------------------------------
                        */

                        if (
                            $type === 7 &&
                            strpos(
                                $display,
                                ";"
                            ) !== false
                        ) {


                            $variants =
                                explode(
                                    ";",
                                    $display
                                );


                            if (
                                isset($user->gender) &&
                                $user->gender === "F"
                            ) {

                                $display =
                                    isset($variants[1])
                                        ? $variants[1]
                                        : $variants[0];

                            } else {

                                $display =
                                    $variants[0];
                            }
                        }


                    ?>


                        <tr>


                            <td>

                                <?php

                                echo $matching
                                    ? exam_print_e(
                                        exam_print_answer_value(
                                            $matching
                                        )
                                    )
                                    : "-";

                                ?>

                            </td>


                            <td>

                                <?php
                                echo $display;
                                ?>

                            </td>


                            <td>

                                <?php

                                echo (
                                    $type === 4 &&
                                    $matching
                                )
                                    ? exam_print_e(
                                        exam_print_answer_value(
                                            $matching,
                                            "reasons"
                                        )
                                    )
                                    : "-";

                                ?>

                            </td>


                        </tr>


                    <?php } ?>


                    </tbody>


                </table>


            </div>


        <?php

        /*
        |--------------------------------------------------------------------------
        | TYPE 5
        |--------------------------------------------------------------------------
        */

        } elseif ($type === 5) {

        ?>


            <div class="answer-label">

                Berkas Jawaban

            </div>


            <div class="answer-content plain">


                <?php


                if (
                    !empty($responses) &&
                    !empty($responses[0]->answers)
                ) {

                    echo exam_print_e(
                        $responses[0]->answers
                    );

                } else {

                    echo "Tidak ada berkas.";
                }


                ?>


            </div>


        <?php

        /*
        |--------------------------------------------------------------------------
        | TYPE 6
        |--------------------------------------------------------------------------
        */

        } elseif ($type === 6) {

        ?>


            <?php if (!empty($responses)) { ?>


                <div class="answer-label">

                    Jawaban Peserta

                </div>


                <div class="answer-content">


                    <p>

                        <strong>
                            Nama:
                        </strong>

                        <?php

                        echo exam_print_e(
                            exam_print_answer_value(
                                $responses[0],
                                "nama"
                            )
                        );

                        ?>

                    </p>


                    <p>

                        <strong>
                            Tanggal:
                        </strong>

                        <?php

                        echo exam_print_e(
                            exam_print_answer_value(
                                $responses[0],
                                "tanggal"
                            )
                        );

                        ?>

                    </p>


                    <p>

                        <strong>
                            Respon Dokumen:
                        </strong>

                        <?php

                        echo exam_print_e(
                            exam_print_answer_value(
                                $responses[0],
                                "respon"
                            )
                        );

                        ?>

                    </p>


                    <div>

                        <?php

                        echo exam_print_answer_value(
                            $responses[0]
                        );

                        ?>

                    </div>


                </div>


            <?php } ?>


        <?php

        /*
        |--------------------------------------------------------------------------
        | TYPE 9 PAULI
        |--------------------------------------------------------------------------
        */

        } elseif ($type === 9) {

        ?>


            <div class="answer-label">

                Jawaban Pauli

            </div>


            <?php


            $pauli = !empty($responses)
                ? json_decode(
                    exam_print_answer_value(
                        $responses[0]
                    )
                )
                : null;


            ?>


            <?php

            if (
                $pauli &&
                isset($pauli->question) &&
                is_array($pauli->question)
            ) {

            ?>


                <div class="answer-content plain">


                    <?php


                    foreach (
                        $pauli->question
                        as $position => $number
                    ) {


                        echo exam_print_e($number);


                        echo ":";


                        echo exam_print_e(
                            isset(
                                $pauli->answer[$position]
                            )
                                ? $pauli->answer[$position]
                                : "-"
                        );


                        echo "&nbsp;&nbsp;";


                        if (
                            ($position + 1) % 12 === 0
                        ) {

                            echo "<br>";
                        }
                    }


                    ?>


                </div>


            <?php } else { ?>


                <div class="answer-content plain">

                    Belum dijawab.

                </div>


            <?php } ?>


        <?php

        /*
        |--------------------------------------------------------------------------
        | OTHER TYPE
        |--------------------------------------------------------------------------
        */

        } else {

        ?>


            <div class="answer-label">

                Jawaban Peserta

            </div>


            <?php if (empty($responses)) { ?>


                <div class="answer-content plain">

                    Belum dijawab.

                </div>


            <?php } ?>


            <?php foreach ($responses as $response) { ?>


                <div
                    class="answer-content<?php echo $type === 2 ? " plain" : ""; ?>"
                >


                    <?php


                    if ($type === 2) {


                        echo exam_print_e(
                            exam_print_answer_value(
                                $response
                            )
                        );


                    } else {


                        echo exam_print_answer_value(
                            $response
                        );
                    }


                    ?>


                </div>


            <?php } ?>


        <?php } ?>


    </div>


    <?php } ?>


<?php } else { ?>


    <p>
        Assessment tidak ditemukan.
    </p>


<?php } ?>


<?php
/*
|--------------------------------------------------------------------------
| JSON
|--------------------------------------------------------------------------
|
| Tidak perlu dikirim ke mPDF.
|
*/
?>

<?php if (!$isPdf) { ?>


    <div
        style="display:none;"
        id="div_json"
        name="div_json"
    >

        <?php echo $result; ?>

    </div>


<?php } ?>


</main>


<?php
/*
|--------------------------------------------------------------------------
| JAVASCRIPT
|--------------------------------------------------------------------------
|
| mPDF tidak membutuhkan JavaScript.
|
*/
?>

<?php if (!$isPdf) { ?>


<script
    src="<?php echo base_url(); ?>dist/js/print.js"
></script>


<?php } ?>


</body>

</html>