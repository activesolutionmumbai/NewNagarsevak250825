<?php
require_once 'config/database.php';

setCorsHeaders();

$database = new Database();
$db = $database->getConnection();

if ($db === null) {
    handleError("Database connection failed");
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            $lang = $_GET['lang'] ?? 'en';
            
            $stmt = $db->prepare("
                SELECT 
                    COALESCE(name_{$lang}, name_en) as name,
                    photo,
                    dob,
                    COALESCE(address_{$lang}, address_en) as address,
                    COALESCE(education_{$lang}, education_en) as education,
                    COALESCE(occupation_{$lang}, occupation_en) as occupation,
                    COALESCE(family_{$lang}, family_en) as family,
                    COALESCE(political_idol_{$lang}, political_idol_en) as political_idol,
                    COALESCE(experience_{$lang}, experience_en) as experience,
                    COALESCE(plans_{$lang}, plans_en) as plans,
                    COALESCE(interests_{$lang}, interests_en) as interests,
                    COALESCE(vision_{$lang}, vision_en) as vision,
                    COALESCE(expertise_{$lang}, expertise_en) as expertise,
                    COALESCE(expectations_{$lang}, expectations_en) as expectations,
                    COALESCE(mentor_{$lang}, mentor_en) as mentor,
                    COALESCE(party_name_{$lang}, party_name_en) as party_name,
                    party_logo
                FROM profile 
                WHERE id = 1
            ");
            $stmt->execute();
            $profile = $stmt->fetch();
            
            if (!$profile) {
                // Return default profile if none exists
                $profile = array(
                    'name' => 'Municipal Councillor',
                    'photo' => 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop',
                    'dob' => '1980-01-01',
                    'address' => 'Ward Office, Municipal Corporation',
                    'education' => 'Bachelor of Arts, Master of Public Administration',
                    'occupation' => 'Public Representative',
                    'family' => 'Married with two children',
                    'political_idol' => 'Mahatma Gandhi',
                    'experience' => '10+ years in public service and community development',
                    'plans' => 'Focus on infrastructure development, education, and healthcare improvements',
                    'interests' => 'Community service, reading, sports',
                    'vision' => 'A prosperous and developed ward with equal opportunities for all',
                    'expertise' => 'Urban planning, public policy, community engagement',
                    'expectations' => 'Support from citizens in making positive changes',
                    'mentor' => 'Senior political leaders and community elders',
                    'party_name' => 'Independent',
                    'party_logo' => ''
                );
            }
            
            sendResponse(array("profile" => $profile));
            break;
            
        default:
            handleError("Method not allowed", 405);
    }
} catch(Exception $e) {
    handleError("Error: " . $e->getMessage());
}
?>