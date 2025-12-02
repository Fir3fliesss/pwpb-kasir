<?php

namespace App\Livewire;

use Livewire\Component;
use View;
use App\Models\User as ModelUser;

class User extends Component
{
    public $pilihanMenu = 'lihat';
    public $nama;
    public $email;
    public $peran;
    public $password;
    public $penggunaTerpilih;
    
    public function pilihEdit($id)
    {
        $this->penggunaTerpilih = ModelUser::findOrFail($id);
        $this->nama = $this->penggunaTerpilih->name;
        $this->email = $this->penggunaTerpilih->email;
        $this->peran = $this->penggunaTerpilih->peran;
        $this->pilihanMenu = 'edit';
    }

    public function pilihHapus($id)
    {
        $this->penggunaTerpilih = ModelUser::findOrFail($id);
        $this->pilihanMenu = 'hapus';
    }
    
    public function hapus()
    {
        $this->penggunaTerpilih->delete();
        $this->reset();
    }
    
    public function batal()
    {
        $this->reset();
    }
    
    public function simpan()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'peran' => 'required|string|max:255',
            'password' => 'required|string|min:8'
        ],
        [
            'nama.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'peran.required' => 'Peran harus diisi',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]
        );
        $user = new ModelUser();
        $user->name = $this->nama;
        $user->email = $this->email;
        $user->peran = $this->peran;
        $user->password = bcrypt($this->password);
        $user->save();

        $this->reset('nama', 'email', 'peran', 'password');
        $this->pilihanMenu = 'lihat';
    }

    public function update()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->penggunaTerpilih->id,
            'peran' => 'required|string|max:255',
            'password' => 'nullable|string|min:8'
        ],
        [
            'nama.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'peran.required' => 'Peran harus diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]
        );

        $this->penggunaTerpilih->name = $this->nama;
        $this->penggunaTerpilih->email = $this->email;
        $this->penggunaTerpilih->peran = $this->peran;

        if ($this->password) {
            $this->penggunaTerpilih->password = bcrypt($this->password);
        }

        $this->penggunaTerpilih->save();

        $this->reset('nama', 'email', 'peran', 'password', 'penggunaTerpilih');
        $this->pilihanMenu = 'lihat';
    }
    
    public function pilihMenu($menu)
    {
        $this->pilihanMenu = $menu;
    }

    public function render()
    {
        return view('livewire.user')->with([
            'semuaPengguna' => ModelUser::all()
        ]);
    }
}
