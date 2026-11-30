class Hewan {
    public void suara() { System.out.println("Suara hewan"); }
}
class Kucing extends Hewan {
    @Override public void suara() { System.out.println("Meong!"); }
}
class Anjing extends Hewan {
    @Override public void suara() { System.out.println("Guk guk!"); }
}
class Ayam extends Hewan {
    @Override public void suara() { System.out.println("Kukuruyuk!"); }
}
class Sapi extends Hewan {
    @Override public void suara() { System.out.println("Mooo!"); }
}
class Bebek extends Hewan {
    @Override public void suara() { System.out.println("Kwek kwek!"); }
}
public class Main {
    static void bunyikan(Hewan objek) { objek.suara(); }
    public static void main(String[] args) {
        Hewan[] daftar = {new Kucing(), new Anjing(), new Ayam(), new Sapi(), new Bebek()};
        for (Hewan hewan : daftar) bunyikan(hewan);
    }
}
