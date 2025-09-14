<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
 {
    public function index()
 {
        return view( 'login' );
    }

    public function auth()
 {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost( 'username' );
        $password = $this->request->getPost( 'password' );

        $user = $model->where( 'username', $username )->first();

        if ( $user ) {
            // Username benar, cek password langsung 
            if ( $user[ 'password' ] === $password ) {
                // Login berhasil
                $session->set( [
                    'username'  => $user[ 'username' ],
                    'role'      => $user[ 'role' ],
                    'logged_in' => true,
                ] );

                // Redirect sesuai role
                if ( $user[ 'role' ] === 'kasir' ) {
                    return redirect()->to( '/dashboard_admin' );
                } elseif ( $user[ 'role' ] === 'owner' ) {
                    return redirect()->to( '/dashboard_owner' );
                } else {
                    return redirect()->to( '/login' )->with( 'error', 'Role tidak dikenal' );
                }
            } else {
                // Username benar, tapi password salah
                return redirect()->to( '/login' )->with( 'error', 'Cek kembali password Anda' );
            }
        } else {
            // Username tidak ditemukan, cek apakah password cocok dengan user lain
            $allUsers = $model->findAll();
            foreach ( $allUsers as $u ) {
                if ( $u[ 'password' ] === $password ) {
                    return redirect()->to( '/login' )->with( 'error', 'Cek kembali username Anda' );
                }
            }

            // Jika username dan password dua-duanya salah
            return redirect()->to( '/login' )->with( 'error', 'Username dan password salah' );
        }
    }

    public function logout()
 {
        session()->destroy();
        return redirect()->to( '/login' );
    }
}
