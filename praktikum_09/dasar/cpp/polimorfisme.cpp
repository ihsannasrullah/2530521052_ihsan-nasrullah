#include <iostream>
#include <vector>
using namespace std;

class Hewan {
public:
    virtual void suara() const { cout << "Suara hewan" << endl; }
    virtual ~Hewan() = default;
};
class Kucing : public Hewan { public: void suara() const override { cout << "Meong!" << endl; } };
class Anjing : public Hewan { public: void suara() const override { cout << "Guk guk!" << endl; } };
class Ayam : public Hewan { public: void suara() const override { cout << "Kukuruyuk!" << endl; } };
class Sapi : public Hewan { public: void suara() const override { cout << "Mooo!" << endl; } };
class Bebek : public Hewan { public: void suara() const override { cout << "Kwek kwek!" << endl; } };

void bunyikan(const Hewan& objek) { objek.suara(); }
int main() {
    Kucing kucing; Anjing anjing; Ayam ayam; Sapi sapi; Bebek bebek;
    vector<const Hewan*> daftar{&kucing, &anjing, &ayam, &sapi, &bebek};
    for (const Hewan* hewan : daftar) bunyikan(*hewan);
    return 0;
}
