 public function UpdateUser_old(Request $request)
    {

        $currentCustomer = $this->getCurrentCustomer();
        $em = $this->getDoctrine()->getManager();
        $customerUsersRepo = $em->getRepository('WirelessSocialCentralBundle:UserCustomerRole');
        $roleRepo = $em->getRepository('WirelessSocialCentralBundle:Role');
        $messages = [];
        $userId = $request->attributes->get('userid');
        $userCustomer =$customerUsersRepo->findBy(["user"=>$userId]);
        $usergroup=[];
        foreach ($userCustomer  as $venusgroup)
        {
            $usergroup[]=$venusgroup->getVenusgroupid();
        }
        $roles = $roleRepo->findAll();
        if ($request->request->get('action')) {

            switch ($request->request->get('action')) {
                case 'edit': //Edit user to this customer
                    $userId = $request->request->get('iduser');
                    $emailAddress = $request->request->get('email');
                    $roleid = $request->request->get('roleid');
                    $venusgroupid = $request->request->get('venusgroupid');
                    $role=$roleRepo->findOneBy(['id'=>$roleid]);
                    $userCustomer= $customerUsersRepo->findOneBy(['customer'=>$currentCustomer, 'user'=>$userId]);
                    $user =$userCustomer->getUser();

                    if (sizeof($venusgroupid) > 0 ) {
                        $groupadd = array_diff($venusgroupid, $usergroup);
                        $grouperemove = array_diff($usergroup, $venusgroupid);
                        if (sizeof($groupadd) > 0) {
                            foreach ($groupadd as $value) {
                                $newRole = new \WirelessSocial\CentralBundle\Entity\UserCustomerRole();
                                $newRole->setCustomer($currentCustomer);
                                $newRole->setUser($user);
                                $newRole->setRole($role);
                                $newRole->setVenusgroupid($value);
                                $em->persist($newRole);
                                $em->flush();
                            }

                            $userCustomer->setCustomer($currentCustomer);
                            $userCustomer->setUser($user);
                            $userCustomer->setRole($role);
                            $em->persist($userCustomer);
                            $em->flush();

                        } elseif (sizeof($grouperemove) > 0) {
                            foreach ($grouperemove as $value) {
                                $remove = $customerUsersRepo->findOneBy(['customer' => $currentCustomer, 'user' => $userId, 'venusgroupid' => $value]);
                                $em->remove($remove);
                                $em->flush();
                            }
                        }
                        else{

                            $userCustomer->setCustomer($currentCustomer);
                            $userCustomer->setUser($user);
                            $userCustomer->setRole($role);
                            $em->persist($userCustomer);
                            $em->flush();
                        }
                    }
                    else{

                        $userCustomer->setCustomer($currentCustomer);
                        $userCustomer->setUser($user);
                        $userCustomer->setRole($role);
                        $em->persist($userCustomer);
                        $em->flush();
                    }
                    $messages[] = ['type'=>'success', 'text'=>"User $emailAddress has been updated"];
                    return $this->redirectToRoute('admin-users',['messages'=> $messages] );

                    break;

            }
        }


        return $this->render('default/admin/edit-users.html.twig', [
            'roles' => $roles,
            'venuegroups' => $this->getCurrentCustomerGroups(),
            'usegroup' => $usergroup,
            'customers' => $this->getCustomersTemplateData(),
            'pages' => $this->getReportPages(),
            'usercustomer' => $userCustomer,
            'messages' => $messages
        ]);


    }/**