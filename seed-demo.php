<?php
// Public, fictional content for an isolated browser Playground, not a site import.
if (!defined('BPF_PUBLIC_PLAYGROUND_DEMO') || !BPF_PUBLIC_PLAYGROUND_DEMO) {
    throw new RuntimeException('This content is only for the Basalio browser demo.');
}
require_once '/wordpress/wp-load.php';
use BasalioPortal\Portal;
wp_set_current_user(1);
wp_update_user(['ID'=>1, 'display_name'=>'Studio owner', 'user_email'=>'owner@example.test']);
update_option('blogname', 'Basalio Studio');
update_option('blogdescription', 'A little more together.');
update_option('blog_public', 0);
update_option('show_on_front', 'page');
update_option('page_on_front', (int) get_option('bpf_portal_page'));
update_option('permalink_structure', '/%postname%/');
$clients=[];
foreach ([['alex-demo','Alex at Forma'],['blair-demo','Blair at Northstar']] as [$login,$name]) {
    $id=wp_insert_user(['user_login'=>$login,'user_pass'=>wp_generate_password(32,true,true),'user_email'=>$login.'@example.test','display_name'=>$name,'role'=>'basalio_portal_client']);
    if (is_wp_error($id)) { throw new RuntimeException('Could not create the fictional client.'); }
    $clients[]=$id;
}
$projects=[
 ['Forma brand identity','A thoughtful identity for a new chapter. Explore the first direction and share feedback with the studio.',$clients[0],'active','2026-12-09'],
 ['Northstar booking experience','A clearer path from discovery to booking. The next direction is ready for a closer look.',$clients[1],'review','2026-12-17'],
 ['Everyday, a little brighter','A seasonal campaign for the small moments that make a day. A fresh art direction and a focused set of launch assets.',$clients[0],'planned','2027-01-08'],
];
foreach ($projects as [$title,$summary,$client,$status,$due]) {
    $id=Portal::mutate('create_project',['title'=>$title,'summary'=>$summary,'client_id'=>$client,'status'=>$status,'due_date'=>$due]);
    if (is_wp_error($id)) { throw new RuntimeException('Could not create a sample project.'); }
    Portal::mutate('add_task',['project_id'=>$id,'title'=>'Review the first direction']);
    Portal::mutate('add_task',['project_id'=>$id,'title'=>'Confirm the delivery checklist']);
    Portal::mutate('add_message',['project_id'=>$id,'content'=>'Welcome to this sample project. Try a task, leave a fictional update, or explore the shared file. Changes belong only to this browser demo.']);
    $data="BASALIO DEMO / FICTIONAL PROJECT\n\nThis sample brief is included to demonstrate private file delivery.\nTry the portal and branding controls using fictional information only.\nNo payment account or email service is connected.\n";
    global $wpdb;
    $wpdb->insert($wpdb->prefix.'bpf_files',['project_id'=>$id,'author_id'=>1,'name'=>'sample-project-brief.txt','mime'=>'text/plain','size'=>strlen($data),'data'=>base64_encode($data),'created_at'=>current_time('mysql')],['%d','%d','%s','%s','%d','%s','%s']);
}
flush_rewrite_rules();
