<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExerciseLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $catalog = $this->exercises();
        $gifMapPath = __DIR__.'/exercise_gif_map.json';
        $gifMap = is_file($gifMapPath)
            ? (json_decode(file_get_contents($gifMapPath), true) ?: [])
            : [];

        foreach ($catalog as $row) {
            [$name, $group, $secondary, $equipment, $difficulty, $pattern, $tempo, $cues, $mistake] = $row;
            $slug = Str::slug($name);
            $existing = Exercise::query()->where('slug', $slug)->first();
            $defaultGif = $gifMap[$name]['gif'] ?? null;

            Exercise::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'muscle_group' => $group,
                    'secondary_muscles' => $secondary,
                    'equipment' => $equipment,
                    'difficulty' => $difficulty,
                    'movement_pattern' => $pattern,
                    'tempo' => $tempo,
                    'gif_url' => $existing?->gif_url ?: $defaultGif,
                    'form_cues' => $cues,
                    'mistakes' => $mistake,
                    'is_default' => true,
                    'created_by_gym_id' => null,
                ]
            );
        }

        $this->command?->info('Seeded '.count($catalog).' exercises in the BodyMaxxing library ('.count($gifMap).' GIFs mapped).');
    }

    private function exercises(): array
    {
        return [
            // CHEST (16)
            ['Bench press', 'Chest', 'Triceps, Front Delts', 'Barbell', 'Intermediate', 'press', '3-1-1-0', ['Retract shoulder blades firmly into the bench', 'Lower bar under control to mid-chest', 'Drive feet into floor and press straight up'], 'Flaring elbows 90° out or bouncing the bar off chest'],
            ['Incline barbell press', 'Chest', 'Upper Chest, Triceps', 'Barbell', 'Intermediate', 'incline_press', '3-1-1-0', ['Set bench to 30° incline', 'Lower bar toward upper chest/clavicle', 'Keep wrists stacked over elbows'], 'Using a bench angle steeper than 45°'],
            ['Decline barbell press', 'Chest', 'Lower Chest, Triceps', 'Barbell', 'Intermediate', 'press', '3-1-1-0', ['Lock legs securely under pads', 'Lower bar smoothly to lower chest', 'Press up without locking elbows violently'], 'Letting shoulders roll forward at lockout'],
            ['Dumbbell bench press', 'Chest', 'Triceps, Front Delts', 'Dumbbells', 'Beginner', 'press', '3-1-1-0', ['Start dumbbells over shoulders', 'Lower until elbows reach ~45° angle', 'Press up in a gentle arc without clanking'], 'Dropping elbows too deep past shoulder comfort'],
            ['Incline dumbbell press', 'Chest', 'Upper Chest, Front Delts', 'Dumbbells', 'Beginner', 'incline_press', '3-1-1-0', ['Bench at 25–30° angle', 'Keep chest tall and blades pinched', 'Pause 1 second near bottom stretch'], 'Arching lower back excessively off the bench'],
            ['Decline dumbbell press', 'Chest', 'Lower Chest, Triceps', 'Dumbbells', 'Beginner', 'press', '2-1-2-0', ['Control the dumbbells on descent', 'Maintain neutral wrists throughout', 'Squeeze lower chest at the top'], 'Rushing reps with momentum'],
            ['Machine chest press', 'Chest', 'Triceps, Front Delts', 'Machine', 'Beginner', 'press', '2-1-2-0', ['Adjust seat so handles align with mid-chest', 'Press forward smoothly', 'Control the return before plates slam'], 'Shrugging shoulders up toward ears'],
            ['Smith machine bench press', 'Chest', 'Triceps, Front Delts', 'Smith Machine', 'Beginner', 'press', '3-1-1-0', ['Align mid-chest directly under bar path', 'Keep shoulder blades retracted', 'Press to just short of full lockout'], 'Setting safety hooks too low'],
            ['Cable chest fly', 'Chest', 'Front Delts', 'Cable', 'Beginner', 'fly', '2-1-2-1', ['Step slightly forward for constant tension', 'Keep soft bend in elbows', 'Squeeze hands together like hugging a tree'], 'Turning the fly into a press by bending elbows deeply'],
            ['Pec deck fly', 'Chest', 'Front Delts', 'Machine', 'Beginner', 'fly', '2-1-2-1', ['Seat height places elbows level with chest', 'Keep upper back glued to pad', 'Pause 1 second on full chest squeeze'], 'Letting elbows snap behind torso'],
            ['Dumbbell chest fly', 'Chest', 'Front Delts', 'Dumbbells', 'Intermediate', 'fly', '3-1-2-0', ['Keep slight fixed elbow bend', 'Open arms until mild chest stretch', 'Bring weights back over chest center'], 'Going too heavy and straining front shoulders'],
            ['Low-to-high cable fly', 'Chest', 'Upper Chest', 'Cable', 'Intermediate', 'fly', '2-1-2-1', ['Set pulleys to bottom notch', 'Sweep arms up and inward to chin level', 'Pause and squeeze upper chest'], 'Swinging torso backward for leverage'],
            ['High-to-low cable fly', 'Chest', 'Lower Chest', 'Cable', 'Intermediate', 'fly', '2-1-2-1', ['Set pulleys above head height', 'Lean slightly forward with braced core', 'Bring handles down in front of hips'], 'Rounding upper back during the squeeze'],
            ['Push-up', 'Chest', 'Triceps, Core', 'Bodyweight', 'Beginner', 'pushup', '2-1-1-0', ['Hands slightly wider than shoulders', 'Keep body in one straight plank line', 'Lower chest near floor, press back up'], 'Sagging hips or craning neck forward'],
            ['Incline push-up', 'Chest', 'Triceps, Core', 'Bodyweight', 'Beginner', 'pushup', '2-1-1-0', ['Hands on sturdy bench or bar', 'Engage glutes and abs tightly', 'Lower chest cleanly to edge'], 'Flaring elbows straight sideways'],
            ['Dips', 'Chest', 'Triceps, Front Delts', 'Parallel Bars', 'Intermediate', 'dip', '3-1-1-0', ['Lean torso slightly forward for chest bias', 'Lower until elbows reach ~90°', 'Press up smoothly without shrugging'], 'Dropping into excessive shoulder stretch'],

            // BACK (16)
            ['Conventional deadlift', 'Back', 'Glutes, Hamstrings, Traps', 'Barbell', 'Advanced', 'hinge', '3-1-1-0', ['Stand with midfoot directly under bar', 'Brace core hard and flatten spine', 'Push floor away keeping bar against shins'], 'Rounding lower back or yanking bar off floor'],
            ['Lat pulldown', 'Back', 'Biceps, Rear Delts', 'Cable', 'Beginner', 'pull', '2-1-2-1', ['Grip slightly outside shoulder width', 'Pull chest up and drive elbows to pockets', 'Control bar smoothly back overhead'], 'Swinging way back to heave the stack'],
            ['Close-grip lat pulldown', 'Back', 'Biceps, Mid Back', 'Cable', 'Beginner', 'pull', '2-1-2-1', ['Use neutral V-bar handle', 'Keep torso upright with slight lean', 'Squeeze lats at bottom of pull'], 'Pulling with arms only without depressing shoulders'],
            ['Pull-up', 'Back', 'Biceps, Core', 'Pull-up Bar', 'Intermediate', 'pull', '3-0-1-1', ['Start from a controlled dead hang', 'Drive elbows down until chin clears bar', 'Lower fully under control'], 'Kipping or cutting range of motion short'],
            ['Chin-up', 'Back', 'Biceps, Forearms', 'Pull-up Bar', 'Intermediate', 'pull', '3-0-1-1', ['Supinated grip shoulder-width apart', 'Keep chest tall toward the bar', 'Pause briefly at top squeeze'], 'Swinging legs for momentum'],
            ['Assisted pull-up', 'Back', 'Biceps', 'Machine', 'Beginner', 'pull', '2-1-2-1', ['Pick counterweight allowing clean 8–12 reps', 'Initiate movement by pulling shoulders down', 'Control the full stretch at top'], 'Bouncing off the bottom knee pad'],
            ['Barbell row', 'Back', 'Lats, Biceps, Core', 'Barbell', 'Intermediate', 'row', '2-1-2-1', ['Hinge torso ~45° with neutral spine', 'Row bar toward lower ribs/navel', 'Pause and squeeze shoulder blades'], 'Using lower-back jerks to stand the weight up'],
            ['Pendlay row', 'Back', 'Lats, Rear Delts', 'Barbell', 'Advanced', 'row', '1-1-1-0', ['Torso nearly parallel to floor', 'Start each rep from a dead stop', 'Explode bar cleanly to lower chest'], 'Rising torso angle on every rep'],
            ['One-arm dumbbell row', 'Back', 'Biceps, Core', 'Dumbbells', 'Beginner', 'row', '2-1-2-1', ['Brace free hand and knee solidly on bench', 'Pull dumbbell back toward hip pocket', 'Stretch lat gently at bottom'], 'Twisting torso open to lift heavier'],
            ['Seated cable row', 'Back', 'Lats, Rear Delts, Biceps', 'Cable', 'Beginner', 'row', '2-1-2-1', ['Sit tall with chest proud and knees bent', 'Pull handle to lower abdomen', 'Let shoulder blades glide forward cleanly'], 'Leaning far back on every pull'],
            ['Chest-supported row', 'Back', 'Mid Back, Rear Delts', 'Machine', 'Beginner', 'row', '2-1-2-1', ['Keep sternum pressed firmly on pad', 'Pull elbows back past torso', 'Hold peak contraction 1 second'], 'Lifting chest off pad to cheat reps'],
            ['T-bar row', 'Back', 'Lats, Traps, Biceps', 'Barbell', 'Intermediate', 'row', '2-1-2-1', ['Hinge stably with braced core', 'Drive elbows tight past ribs', 'Lower under full control'], 'Rounding upper back under heavy load'],
            ['Straight-arm pulldown', 'Back', 'Lats, Core', 'Cable', 'Beginner', 'pull', '2-1-2-1', ['Stand tall with slight hip hinge', 'Keep arms nearly straight sweeping bar to thighs', 'Pause on lat squeeze at bottom'], 'Bending elbows and turning into triceps pushdown'],
            ['Back extension', 'Back', 'Glutes, Hamstrings', 'Hyperextension Bench', 'Beginner', 'hinge', '2-1-2-1', ['Set pad just below hip crease', 'Lower with flat neutral spine', 'Raise torso to straight line — no over-arching'], 'Hyperextending lower back past neutral'],
            ['Rack pull', 'Back', 'Traps, Glutes', 'Barbell', 'Advanced', 'hinge', '2-1-1-1', ['Set pins around knee height', 'Tighten lats and pull slack out of bar', 'Lock hips smoothly without leaning back'], 'Slamming weight onto pins aggressively'],
            ['Inverted row', 'Back', 'Biceps, Core', 'Smith Machine', 'Beginner', 'row', '2-1-2-1', ['Body rigid from heels to head', 'Pull chest all the way to bar', 'Control descent slowly'], 'Dropping hips toward the floor'],

            // SHOULDERS (14)
            ['Overhead press', 'Shoulders', 'Triceps, Core', 'Barbell', 'Intermediate', 'incline_press', '2-1-1-0', ['Bar rests across front delts with stacked wrists', 'Squeeze glutes and abs to protect back', 'Press straight overhead pulling head slightly back'], 'Excessively arching lower back'],
            ['Dumbbell shoulder press', 'Shoulders', 'Triceps', 'Dumbbells', 'Beginner', 'incline_press', '2-1-2-0', ['Keep elbows slightly forward (~30° scapular plane)', 'Press until arms extend cleanly', 'Lower to ear/jaw height'], 'Clanging dumbbells hard at the top'],
            ['Arnold press', 'Shoulders', 'Front & Side Delts, Triceps', 'Dumbbells', 'Intermediate', 'incline_press', '2-1-2-0', ['Start palms facing you in front of face', 'Rotate smoothly outward while pressing up', 'Reverse rotation gently on descent'], 'Moving too fast and losing rotation control'],
            ['Machine shoulder press', 'Shoulders', 'Triceps', 'Machine', 'Beginner', 'incline_press', '2-1-2-0', ['Align seat so handles start near ear level', 'Keep head and back against pad', 'Control lowering phase smoothly'], 'Bouncing weight off bottom stop'],
            ['Lateral raise', 'Shoulders', 'Upper Traps', 'Dumbbells', 'Beginner', 'raise', '2-0-2-1', ['Stand tall with slight forward torso lean', 'Lead with elbows out to shoulder height', 'Lower slowly keeping tension'], 'Swinging hips to throw dumbbells upward'],
            ['Cable lateral raise', 'Shoulders', 'Upper Traps', 'Cable', 'Intermediate', 'raise', '2-0-2-1', ['Set pulley at wrist height', 'Sweep arm outward keeping constant tension', 'Pause 1 second at shoulder level'], 'Shrugging trap before lifting arm'],
            ['Machine lateral raise', 'Shoulders', 'Traps', 'Machine', 'Beginner', 'raise', '2-1-2-1', ['Align shoulder joint with machine pivot', 'Drive pads out using elbows', 'Control lower phase steadily'], 'Leaning sideways for momentum'],
            ['Front raise', 'Shoulders', 'Upper Chest', 'Dumbbells', 'Beginner', 'raise', '2-0-2-1', ['Keep soft bend in elbows', 'Raise to shoulder height smoothly', 'Avoid rocking torso backward'], 'Swinging dumbbells above head height'],
            ['Rear delt fly', 'Shoulders', 'Mid Back', 'Dumbbells', 'Beginner', 'fly', '2-1-2-1', ['Hinge forward nearly flat or sit chest on knees', 'Open arms wide squeezing rear delts', 'Pause briefly at top'], 'Pulling arms back like a row with traps'],
            ['Reverse pec deck', 'Shoulders', 'Mid Back', 'Machine', 'Beginner', 'fly', '2-1-2-1', ['Chest firmly against pad, handles at shoulder height', 'Push hands outward in wide arc', 'Control return slowly'], 'Letting shoulders roll forward on return'],
            ['Face pull', 'Shoulders', 'Upper Back, Rotator Cuff', 'Cable', 'Beginner', 'pull', '2-1-2-1', ['Set rope pulley around upper chest/face level', 'Pull rope apart toward ears/forehead', 'Rotate thumbs backward at peak'], 'Pulling too low toward the chest'],
            ['Upright row', 'Shoulders', 'Traps, Biceps', 'Barbell', 'Intermediate', 'pull', '2-1-2-1', ['Use slightly wider than shoulder-width grip', 'Pull elbows up to chest/shoulder height', 'Lower under steady control'], 'Narrow grip causing shoulder pinching'],
            ['Barbell shrug', 'Shoulders', 'Upper Traps, Forearms', 'Barbell', 'Beginner', 'shrug', '1-2-2-0', ['Keep arms straight holding bar at thighs', 'Elevate shoulders straight up toward ears', 'Hold top squeeze for 2 full seconds'], 'Rolling shoulders in circles'],
            ['Dumbbell shrug', 'Shoulders', 'Upper Traps, Forearms', 'Dumbbells', 'Beginner', 'shrug', '1-2-2-0', ['Stand tall with neck neutral', 'Lift traps straight upward smoothly', 'Lower fully for a complete stretch'], 'Jutting chin forward during reps'],

            // BICEPS (10)
            ['Barbell curl', 'Biceps', 'Forearms', 'Barbell', 'Beginner', 'curl', '2-1-2-1', ['Pin elbows softly near your sides', 'Curl bar up keeping wrists neutral', 'Lower slowly for 2 seconds'], 'Swinging torso backward to lift'],
            ['EZ-bar curl', 'Biceps', 'Forearms', 'EZ Bar', 'Beginner', 'curl', '2-1-2-1', ['Grip angled handles to ease wrist strain', 'Keep upper arms still throughout', 'Squeeze hard at top'], 'Dropping bar rapidly on descent'],
            ['Dumbbell biceps curl', 'Biceps', 'Forearms', 'Dumbbells', 'Beginner', 'curl', '2-1-2-1', ['Rotate palms upward as you curl', 'Keep shoulders relaxed down', 'Full extension at bottom'], 'Shrugging shoulders up on final reps'],
            ['Hammer curl', 'Biceps', 'Brachialis, Forearms', 'Dumbbells', 'Beginner', 'curl', '2-1-2-1', ['Maintain neutral thumbs-up grip', 'Curl directly toward front shoulder', 'Control down smoothly'], 'Swinging dumbbells across chest'],
            ['Incline dumbbell curl', 'Biceps', 'Long Head', 'Dumbbells', 'Intermediate', 'curl', '3-1-2-1', ['Set bench to 45–55° incline', 'Keep elbows pinned behind torso', 'Curl without drifting elbows forward'], 'Lifting head and shoulders off bench'],
            ['Preacher curl', 'Biceps', 'Forearms', 'EZ Bar', 'Beginner', 'curl', '3-1-2-1', ['Nest triceps flush against pad', 'Lower smoothly without snapping elbows', 'Squeeze up to top 90%'], 'Bouncing violently off bottom extension'],
            ['Concentration curl', 'Biceps', 'Peak Biceps', 'Dumbbells', 'Beginner', 'curl', '2-1-2-1', ['Brace elbow solidly against inner thigh', 'Curl slowly squeezing bicep peak', 'Fully control the negative'], 'Using shoulder drift instead of pure curl'],
            ['Cable biceps curl', 'Biceps', 'Forearms', 'Cable', 'Beginner', 'curl', '2-1-2-1', ['Stand one step back for constant tension', 'Keep elbows fixed at sides', 'Pause briefly at peak squeeze'], 'Leaning backward against the cable pull'],
            ['Spider curl', 'Biceps', 'Short Head', 'Dumbbells', 'Intermediate', 'curl', '2-1-2-1', ['Chest supported on incline bench', 'Let arms hang vertically under shoulders', 'Curl strictly with zero body sway'], 'Pulling elbows back behind torso'],
            ['Reverse curl', 'Biceps', 'Brachioradialis, Forearms', 'Barbell', 'Beginner', 'curl', '2-1-2-1', ['Hold bar overhand (palms down)', 'Keep wrists flat and straight', 'Control the full range of motion'], 'Bending wrists limp upward'],

            // TRICEPS (10)
            ['Triceps pushdown', 'Triceps', 'Forearms', 'Cable', 'Beginner', 'extension', '2-1-2-1', ['Keep elbows pinned tight against ribs', 'Extend arms smoothly until straight', 'Return bar to chest height only'], 'Flaring elbows out and using chest weight'],
            ['Rope triceps pushdown', 'Triceps', 'Forearms', 'Cable', 'Beginner', 'extension', '2-1-2-1', ['Start rope near chest', 'Flare rope ends apart at full extension', 'Hold squeeze 1 second at bottom'], 'Leaning whole bodyweight over the stack'],
            ['Skull crusher', 'Triceps', 'Anconeus', 'EZ Bar', 'Intermediate', 'extension', '3-1-1-0', ['Hold bar directly above shoulders/eyes', 'Bend only elbows lowering toward forehead', 'Extend cleanly keeping upper arms steady'], 'Flaring elbows wide or lowering onto nose'],
            ['Overhead triceps extension', 'Triceps', 'Long Head', 'Dumbbells', 'Beginner', 'extension', '3-1-2-0', ['Keep elbows pointing forward near ears', 'Lower dumbbell deep behind head', 'Press smoothly straight overhead'], 'Arching lower back excessively'],
            ['Cable overhead extension', 'Triceps', 'Long Head', 'Cable', 'Beginner', 'extension', '2-1-2-1', ['Face away from stack in split stance', 'Keep core tight and elbows tucked', 'Extend arms fully in front/overhead'], 'Allowing elbows to swing wildly'],
            ['Close-grip bench press', 'Triceps', 'Chest, Front Delts', 'Barbell', 'Intermediate', 'press', '3-1-1-0', ['Hands roughly shoulder-width apart', 'Tuck elbows softly close to sides', 'Drive up strongly through palms'], 'Gripping hands too close together (wrist pain)'],
            ['Triceps kickback', 'Triceps', 'Rear Delts', 'Dumbbells', 'Beginner', 'extension', '2-1-2-1', ['Hinge forward keeping upper arm parallel to floor', 'Extend forearm straight backward', 'Pause and squeeze hard at lockout'], 'Dropping elbow down between reps'],
            ['Bench dip', 'Triceps', 'Front Delts, Chest', 'Bench', 'Beginner', 'dip', '2-1-2-0', ['Keep back grazing edge of bench', 'Lower until elbows hit ~90°', 'Press straight up steadily'], 'Letting shoulders roll inward painfully'],
            ['Diamond push-up', 'Triceps', 'Chest, Core', 'Bodyweight', 'Intermediate', 'pushup', '2-1-1-0', ['Place hands under chest forming diamond', 'Keep elbows angled close to torso', 'Body rigid from heels to head'], 'Sagging lower back'],
            ['Single-arm cable pushdown', 'Triceps', 'Forearms', 'Cable', 'Intermediate', 'extension', '2-1-2-1', ['Use neutral or underhand grip', 'Keep shoulder locked downward', 'Smooth full extension each rep'], 'Rushing reps with shoulder twist'],

            // LEGS (18)
            ['Back squat', 'Legs', 'Glutes, Core, Lower Back', 'Barbell', 'Intermediate', 'squat', '3-1-1-0', ['Bar resting firmly across upper traps', 'Brace core, sit hips down between heels', 'Drive knees in line with toes to stand'], 'Caving knees inward or heels lifting'],
            ['Front squat', 'Legs', 'Quads, Core, Upper Back', 'Barbell', 'Advanced', 'squat', '3-1-1-0', ['Elbows high creating shelf on front delts', 'Keep torso as upright as possible', 'Drive elbows up out of the bottom'], 'Dropping elbows and rolling forward'],
            ['Goblet squat', 'Legs', 'Glutes, Core', 'Dumbbells', 'Beginner', 'squat', '3-1-1-0', ['Hold weight tight against upper chest', 'Elbows drop inside knees at bottom', 'Stand tall squeezing glutes'], 'Letting weight pull chest forward'],
            ['Bodyweight squat', 'Legs', 'Glutes, Core', 'Bodyweight', 'Beginner', 'squat', '2-1-2-0', ['Feet shoulder-width, toes slightly out', 'Hips back and down with tall chest', 'Drive through whole foot'], 'Shifting weight entirely onto toes'],
            ['Hack squat', 'Legs', 'Glutes', 'Machine', 'Intermediate', 'squat', '3-1-1-0', ['Keep lower back & head firmly against pad', 'Lower deep under full control', 'Press smoothly without snapping knees'], 'Lifting hips off back pad at bottom'],
            ['Leg press', 'Legs', 'Glutes', 'Machine', 'Beginner', 'squat', '3-1-1-0', ['Feet shoulder-width mid-platform', 'Lower until knees reach ~90° without tailbone tuck', 'Press through heels/midfoot'], 'Locking knees completely straight at top'],
            ['Bulgarian split squat', 'Legs', 'Glutes, Core', 'Dumbbells', 'Intermediate', 'lunge', '3-1-1-0', ['Rear foot resting lightly on bench behind', 'Lower back knee straight toward floor', 'Push firmly through front heel'], 'Standing too narrow causing balance wobble'],
            ['Walking lunge', 'Legs', 'Glutes, Core', 'Dumbbells', 'Beginner', 'lunge', '2-1-1-0', ['Take controlled long stride forward', 'Lower until both knees near 90°', 'Keep torso upright and drive up'], 'Front knee slamming inward or onto floor'],
            ['Reverse lunge', 'Legs', 'Glutes, Hamstrings', 'Dumbbells', 'Beginner', 'lunge', '2-1-1-0', ['Step smoothly backward landing softly', 'Front shin stays mostly vertical', 'Drive through front foot to stand'], 'Bouncing rear knee harshly off floor'],
            ['Step-up', 'Legs', 'Glutes, Balance', 'Dumbbells', 'Beginner', 'lunge', '2-1-2-0', ['Place whole front foot firmly on box', 'Drive up using front leg — minimal back push', 'Lower slowly back to floor'], 'Pushing heavily off trailing toes'],
            ['Leg extension', 'Legs', 'Quads', 'Machine', 'Beginner', 'extension', '2-1-2-1', ['Align knee joint with machine pivot', 'Extend legs squeezing quads at top', 'Lower under full control'], 'Kicking pad violently with momentum'],
            ['Leg curl', 'Legs', 'Hamstrings, Calves', 'Machine', 'Beginner', 'curl', '2-1-2-1', ['Keep hips pressed flat into bench/pad', 'Curl heels smoothly toward glutes', 'Pause 1 second on squeeze'], 'Lifting hips up to heave weight'],
            ['Seated leg curl', 'Legs', 'Hamstrings', 'Machine', 'Beginner', 'curl', '2-1-2-1', ['Clamp lap pad firmly over thighs', 'Drive heels cleanly under seat', 'Control the lengthening return'], 'Shortening bottom range of motion'],
            ['Romanian deadlift', 'Legs', 'Hamstrings, Glutes, Back', 'Barbell', 'Intermediate', 'hinge', '3-1-1-0', ['Soft fixed bend in knees', 'Push hips straight backward keeping bar on thighs', 'Stop at mid-shin hamstring stretch and drive hips forward'], 'Rounding lower back trying to reach floor'],
            ['Dumbbell Romanian deadlift', 'Legs', 'Hamstrings, Glutes', 'Dumbbells', 'Beginner', 'hinge', '3-1-1-0', ['Slide dumbbells snugly along legs', 'Keep chin neutral with spine', 'Squeeze glutes at top standing'], 'Turning movement into a squat'],
            ['Stiff-leg deadlift', 'Legs', 'Hamstrings, Lower Back', 'Barbell', 'Advanced', 'hinge', '3-1-1-0', ['Maintain near-straight legs with soft knees', 'Lower bar slowly along shins', 'Keep core maximally braced'], 'Using excessive weight with rounded back'],
            ['Standing calf raise', 'Legs', 'Soleus', 'Machine', 'Beginner', 'calf', '2-2-2-1', ['Drop heels deeply for full stretch', 'Rise tall onto big toe balls', 'Hold peak squeeze for 1–2 seconds'], 'Bouncing rapidly without pausing'],
            ['Seated calf raise', 'Legs', 'Gastrocnemius', 'Machine', 'Beginner', 'calf', '2-2-2-1', ['Place knee pads securely near knees', 'Lower heels slowly to deep stretch', 'Pause firmly at top contraction'], 'Using tiny half-range bouncy reps'],

            // GLUTES (6)
            ['Hip thrust', 'Glutes', 'Hamstrings, Core', 'Barbell', 'Intermediate', 'bridge', '2-2-2-1', ['Upper back anchored solidly across bench', 'Tuck chin slightly looking forward', 'Drive through heels to full flat bridge'], 'Overarching lower back instead of squeezing glutes'],
            ['Glute bridge', 'Glutes', 'Hamstrings, Core', 'Bodyweight', 'Beginner', 'bridge', '2-2-2-1', ['Heels planted hip-width near glutes', 'Squeeze glutes to lift hips level', 'Hold 2 seconds at top'], 'Pushing through toes only'],
            ['Cable kickback', 'Glutes', 'Hamstrings', 'Cable', 'Beginner', 'hinge', '2-1-2-1', ['Brace core and hold upright post', 'Extend heel smoothly straight backward', 'Squeeze glute without arching spine'], 'Swinging lower back to kick higher'],
            ['Hip abduction machine', 'Glutes', 'Outer Thighs', 'Machine', 'Beginner', 'fly', '2-1-2-1', ['Sit tall against pad (or lean slightly forward)', 'Press knees smoothly outward', 'Hold peak squeeze 1 second'], 'Slamming weight stack together'],
            ['Sumo squat', 'Glutes', 'Inner Thighs, Quads', 'Dumbbells', 'Beginner', 'squat', '3-1-1-0', ['Wide stance, toes pointed ~35° outward', 'Sink hips straight down keeping chest up', 'Push knees out tracking toes'], 'Knees collapsing inward on ascent'],
            ['Good morning', 'Glutes', 'Hamstrings, Lower Back', 'Barbell', 'Advanced', 'hinge', '3-1-1-0', ['Keep bar pinned firmly across upper back', 'Push hips back with flat neutral spine', 'Stand tall by driving hips forward'], 'Starting too heavy and rounding torso'],

            // CORE (12)
            ['Plank', 'Core', 'Shoulders, Glutes', 'Bodyweight', 'Beginner', 'core', 'HOLD', ['Elbows directly beneath shoulders', 'Tuck pelvis slightly and brace abs', 'Hold straight line head to heels'], 'Hips sagging low or piking way high'],
            ['Side plank', 'Core', 'Obliques, Shoulders', 'Bodyweight', 'Beginner', 'core', 'HOLD', ['Elbow directly beneath bottom shoulder', 'Lift hips into straight lateral line', 'Breathe steadily throughout hold'], 'Letting top shoulder or hip collapse'],
            ['Dead bug', 'Core', 'Deep Abs, Hip Flexors', 'Bodyweight', 'Beginner', 'core', '3-1-3-1', ['Press lower back flush into floor', 'Extend opposite arm & leg slowly', 'Return cleanly without back arching'], 'Allowing gap under lower back'],
            ['Crunch', 'Core', 'Upper Abs', 'Bodyweight', 'Beginner', 'core', '2-1-2-1', ['Hands gently behind temples — never yank neck', 'Curl ribcage slightly toward pelvis', 'Exhale on peak squeeze'], 'Pulling head up aggressively with hands'],
            ['Cable crunch', 'Core', 'Rectus Abdominis', 'Cable', 'Intermediate', 'core', '2-1-2-1', ['Kneel solidly with rope at sides of head', 'Round upper spine bringing elbows toward thighs', 'Keep hips locked in place'], 'Sitting back on heels instead of crunching'],
            ['Hanging leg raise', 'Core', 'Lower Abs, Hip Flexors', 'Pull-up Bar', 'Intermediate', 'core', '2-1-2-1', ['Start from steady hang with engaged shoulders', 'Curl pelvis upward lifting legs smoothly', 'Lower slowly without swinging'], 'Swinging legs forward with momentum'],
            ['Captain chair knee raise', 'Core', 'Lower Abs', 'Machine', 'Beginner', 'core', '2-1-2-1', ['Press lower back solidly against pad', 'Draw knees smoothly up toward chest', 'Pause and control descent'], 'Dropping knees heavily without tension'],
            ['Russian twist', 'Core', 'Obliques', 'Bodyweight', 'Beginner', 'core', '2-0-2-0', ['Sit tall leaning slightly back', 'Rotate ribcage smoothly side to side', 'Keep gaze following hands'], 'Moving only arms while torso stays frozen'],
            ['Ab wheel rollout', 'Core', 'Lats, Shoulders', 'Ab Wheel', 'Advanced', 'core', '3-1-2-0', ['Brace abs and tuck tailbone', 'Roll out only as far as spine stays flat', 'Pull back with abs, not hips'], 'Sagging lower back at full extension'],
            ['Mountain climber', 'Core', 'Cardio, Shoulders', 'Bodyweight', 'Beginner', 'cardio', 'FAST', ['High plank wrists under shoulders', 'Drive knees swiftly toward chest', 'Keep hips low and level'], 'Bouncing hips high into a pike'],
            ['Hollow body hold', 'Core', 'Deep Abs', 'Bodyweight', 'Intermediate', 'core', 'HOLD', ['Glue lower back firmly to floor', 'Lift shoulder blades & legs gently', 'Maintain steady breathing'], 'Arching lower back off the mat'],
            ['Pallof press', 'Core', 'Obliques, Anti-Rotation', 'Cable', 'Beginner', 'core', '2-2-2-0', ['Stand perpendicular to pulley at chest height', 'Press handle straight forward resisting twist', 'Hold 2 seconds extended'], 'Rotating torso toward the cable'],

            // FOREARMS (4)
            ['Wrist curl', 'Forearms', 'Grip', 'Dumbbells', 'Beginner', 'curl', '2-1-2-1', ['Rest forearms comfortably on bench or thighs', 'Lower wrists to gentle finger stretch', 'Curl palms upward tightly'], 'Lifting elbows off support'],
            ['Reverse wrist curl', 'Forearms', 'Wrist Extensors', 'Dumbbells', 'Beginner', 'curl', '2-1-2-1', ['Palms facing down across bench edge', 'Raise backs of hands smoothly', 'Control lower phase steadily'], 'Using overly heavy dumbbells'],
            ['Farmer walk', 'Forearms', 'Core, Traps, Grip', 'Dumbbells', 'Beginner', 'shrug', 'WALK', ['Hold heavy dumbbells tightly at sides', 'Stand tall with packed shoulders', 'Walk brisk, controlled steady steps'], 'Slouching forward or tilting sideways'],
            ['Dead hang', 'Forearms', 'Lats, Shoulders, Grip', 'Pull-up Bar', 'Beginner', 'pull', 'HOLD', ['Full grip wrapping thumb securely', 'Relax spine gently keeping shoulders engaged', 'Breathe calmly and steadily'], 'Shrugging painfully into neck'],

            // CARDIO & HIIT (8)
            ['Treadmill incline walk', 'Cardio & HIIT', 'Glutes, Calves', 'Treadmill', 'Beginner', 'cardio', 'STEADY', ['Set incline 8–12% at brisk 4–5 km/h pace', 'Stand upright without hanging on rails', 'Swing arms naturally'], 'Holding tightly onto console handrails'],
            ['Running', 'Cardio & HIIT', 'Legs, Core', 'Treadmill', 'Intermediate', 'cardio', 'STEADY', ['Relax shoulders and land midfoot', 'Keep cadence light and rhythmic', 'Maintain tall forward posture'], 'Overstriding hard onto heels'],
            ['Walking', 'Cardio & HIIT', 'Full Body', 'Bodyweight', 'Beginner', 'cardio', 'STEADY', ['Brisk comfortable pace', 'Shoulders relaxed, chest tall', 'Great for daily recovery & fat loss'], 'Slouching forward looking down at phone'],
            ['Cycling', 'Cardio & HIIT', 'Quads, Calves', 'Bike', 'Beginner', 'cardio', 'STEADY', ['Seat height leaves slight knee bend at bottom', 'Keep cadence smooth 70–95 RPM', 'Brace core gently'], 'Seat set too low causing knee strain'],
            ['Rowing machine', 'Cardio & HIIT', 'Back, Legs, Core', 'Rower', 'Intermediate', 'row', '1-1-2-0', ['Drive Legs → Lean Back → Pull Handle', 'Reverse Handle → Hinge → Bend Knees', 'Keep spine tall throughout stroke'], 'Pulling with arms first before leg drive'],
            ['Jump rope', 'Cardio & HIIT', 'Calves, Forearms', 'Jump Rope', 'Intermediate', 'cardio', 'FAST', ['Turn rope primarily with wrists', 'Keep jumps low (1–2 cm off floor)', 'Land softly on balls of feet'], 'Jumping high with stiff flat feet'],
            ['Battle ropes', 'Cardio & HIIT', 'Shoulders, Core', 'Battle Ropes', 'Intermediate', 'cardio', 'FAST', ['Athletic quarter-squat stance', 'Drive alternate crisp waves smoothly', 'Keep core tightly braced'], 'Standing upright with zero leg bend'],
            ['Burpee', 'Cardio & HIIT', 'Chest, Legs, Core', 'Bodyweight', 'Intermediate', 'cardio', 'FAST', ['Step or jump smoothly to solid plank', 'Keep abs engaged before chest touches', 'Land softly out of vertical hop'], 'Sagging lower back during plank hop'],

            // FULL BODY & MOBILITY (6)
            ['Kettlebell swing', 'Full Body & Mobility', 'Glutes, Hamstrings, Core', 'Kettlebell', 'Intermediate', 'hinge', '1-1-1-0', ['Hike kettlebell firmly between hips', 'Snap hips forcefully to float bell to chest', 'Let arms act purely as ropes'], 'Squatting down instead of hip-hinging'],
            ['Kettlebell thruster', 'Full Body & Mobility', 'Legs, Shoulders, Core', 'Kettlebell', 'Intermediate', 'squat', '2-0-1-0', ['Hold bells comfortably in rack position', 'Descend cleanly into deep squat', 'Drive smoothly up straight into overhead press'], 'Pressing before hips finish rising'],
            ['Jump squat', 'Full Body & Mobility', 'Quads, Glutes, Power', 'Bodyweight', 'Intermediate', 'squat', '1-0-1-0', ['Lower smoothly to half-squat', 'Explode upward landing quietly toe-to-heel', 'Reset balance cleanly before next rep'], 'Landing hard with locked straight knees'],
            ['Box jump', 'Full Body & Mobility', 'Legs, Power, Core', 'Plyo Box', 'Intermediate', 'squat', '1-1-1-0', ['Swing arms back and explode upward', 'Land softly on whole foot with knees bent', 'Always step down instead of jumping down'], 'Jumping backward off box onto Achilles'],
            ['Cat-cow stretch', 'Full Body & Mobility', 'Spine, Core, Back', 'Mat', 'Beginner', 'stretch', '3-2-3-2', ['Inhale dropping belly and lifting chest (Cow)', 'Exhale rounding spine gently upward (Cat)', 'Move slowly one vertebra at a time'], 'Forcing neck sharply past comfort'],
            ['Hip flexor stretch', 'Full Body & Mobility', 'Quads, Lower Back', 'Mat', 'Beginner', 'stretch', 'HOLD', ['Half-kneeling stance, rear knee padded', 'Tuck pelvis gently backward (squeeze glute)', 'Shift slightly forward until front-hip stretch'], 'Arching lower back instead of tucking pelvis'],
            ['Thoracic mobility', 'Full Body & Mobility', 'Upper Back, Shoulders', 'Mat', 'Beginner', 'stretch', 'HOLD', ['Side-lying or quadruped open-book rotation', 'Keep hips quiet while chest rotates open', 'Exhale into each gentle stretch'], 'Yanking shoulder aggressively'],
            ['Hamstring stretch', 'Full Body & Mobility', 'Lower Back, Calves', 'Mat', 'Beginner', 'stretch', 'HOLD', ['Keep spine tall and hinge gently from hips', 'Relax breathing for 30–45 seconds per side', 'Never bounce sharply into tightness'], 'Rounding upper back aggressively'],
            ['Shoulder dislocation stretch', 'Full Body & Mobility', 'Chest, Rotator Cuff', 'PVC Pipe / Band', 'Beginner', 'stretch', '3-1-3-1', ['Take wide relaxed grip on band or stick', 'Trace smooth arc overhead and behind back', 'Stop immediately if sharp pain'], 'Narrow grip causing joint pinch'],
            ['Foam roll recovery', 'Full Body & Mobility', 'Quads, Back, Glutes', 'Foam Roller', 'Beginner', 'stretch', 'SLOW', ['Roll slowly over tight muscle bellies', 'Pause 20s on tender spots breathing deeply', 'Avoid rolling directly over lower spine joints'], 'Rolling frantically fast'],
        ];
    }
}
