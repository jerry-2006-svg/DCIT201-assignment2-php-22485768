Student Academic Record

A small PHP class that keeps a student's course scores safe.
Run it with:

php index.php
private vs readonly

They control two different things.

private controls who can access a property. Only code inside StudentRecord can read or change it. The class itself can still change it as often as it likes.

readonly controls whether a property can change. It is set once, from inside the class, and after that nothing can change it, not even the class's own methods.

Why $studentId is public readonly

Other code needs to read the ID, and there is no harm in that. It must never change after the record is created. public readonly allows exactly this without needing a getter.

Why $scores is private

Scores must change over time as courses are added, so the array cannot be readonly. It also must not be changed directly from outside, or someone could store 150 or add a badly formatted course code. Making it private forces every new score through addScore(), where it is checked.