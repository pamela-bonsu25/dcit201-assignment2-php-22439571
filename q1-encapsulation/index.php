<?php
require_once __DIR__ . '/StudentRecord.php';
$r = new StudentRecord('22439571', 'Pamela');
echo "Student: {$r->getName()} ({$r->studentId})\n";
var_dump($r->addScore('DCIT 201', 84.5), $r->addScore('DCIT 203', 76.0));
echo "Above 100: " . ($r->addScore('DCIT 205', 105) ? 'OK' : 'Rejected') . "\n";
echo "Duplicate: " . ($r->addScore('DCIT 201', 90) ? 'OK' : 'Rejected') . "\n";
echo "Bad code: " . ($r->addScore('dcit201', 80) ? 'OK' : 'Rejected') . "\n";
echo "Count: {$r->getCourseCount()} | Avg: {$r->getAverage()} | DCIT 201 Grade: {$r->getGrade('DCIT 201')} | Missing: {$r->getGrade('ENGL 101')}\n";
try { $r->setName('  '); } catch (InvalidArgumentException $e) { echo "Empty name: {$e->getMessage()}\n"; }
try { $r->scores = []; } catch (Error $e) { echo "Private scores: {$e->getMessage()}\n"; }
try { $r->studentId = '00000000'; } catch (Error $e) { echo "Readonly ID: {$e->getMessage()}\n"; }

