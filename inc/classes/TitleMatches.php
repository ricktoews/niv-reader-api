<?php
namespace Titles;

class TitleMatches {
	function __construct()
	{
	}

    private function _parse_name($str) {
      $parts = explode(' ', $str);
      $lastNdx = sizeof($parts) - 1;
      $lastPart = $parts[$lastNdx];
      if ($lastNdx > 0 && 1*$lastPart > 0) {
        $chapter = $lastPart;
        $book = strrev(trim(strstr(strrev($str), ' ')));
      } else {
        $chapter = '';
        $book = $str;
      }
      return array(
        'book' => $book,
        'chapter' => $chapter
      );
    }

	public function get($str) {
		global $dbh;
        $ref = $this->_parse_name($str);
        $includeChapter = '';
        if ($ref['chapter']) {
          $ch = $ref['chapter'];
          $includeChapter = "AND bible_chapter LIKE '$ch%'";
        }
        $book = $ref['book'];

        $sql = "
			SELECT DISTINCT bible_book, bible_chapter 
            FROM bible_niv
			WHERE bible_book LIKE '$book%'
            $includeChapter
            ORDER BY bible_book, CAST(bible_chapter AS unsigned)
               ";
        $matches = array();
        $stmt = $dbh->prepare($sql);
        $stmt->bindColumn('bible_book', $bible_book);
        $stmt->bindColumn('bible_chapter', $bible_chapter);
        if ($stmt->execute()) {
            while ($stmt->fetch()) {
                $matches[] = array(
                    'book' => $bible_book,
                    'chapter' => $bible_chapter,
                );
            }
        }

        return $matches;
    }
}

