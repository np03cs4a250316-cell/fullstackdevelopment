<?php

// 1. Turns a number into text: 6 -> "6 weeks", 1 -> "1 week"
function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// 2. Keeps only the courses that match one level (e.g. "Beginner")
function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

// 3. Builds a list of lines like "Web Development (8 weeks)"
function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

// 4. Adds up all the weeks and returns one number
function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
