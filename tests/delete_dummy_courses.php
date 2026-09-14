<?php
App\Models\Course::where('id', '!=', 11)->delete();
echo "Dummy courses deleted successfully.";
