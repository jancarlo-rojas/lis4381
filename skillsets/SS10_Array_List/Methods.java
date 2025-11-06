import java.util.Scanner;
import java.util.ArrayList; //needed for ArrayList

public class Methods
{
    public static void getRequirements() 
    {
        //display operational messages
        System.out.println("Developer: Jancarlo Rojas");
        System.out.println("Program populates ArrayList of strings with user-entered animal type values.");
        System.out.println("Examples: Polar bear, Guinea pig, dog, cat, bird.");
        System.out.println("Program displays ArrayList values after each iteration, as well as size.");
        System.out.println(); //print blank line
    }

    public static void createArrayList() 
    {
        //create program variables/objects
        //create Scanner object
        Scanner sc = new Scanner(System.in);
        ArrayList<String> obj = new ArrayList<String>(); //create String type ArrayList
        String myStr = "";
        String choice = "y";
        int num = 0;

        while (choice.equals("y"))
        {
            System.out.print("Enter animal type: ");
            myStr = sc.nextLine(); //add String object
            obj.add(myStr); //returns ArrayList size
            num = obj.size(); //returns ArrayList size
            System.out.println("ArrayList elements:" + obj + "\nArrayList Size = " + num);
            System.out.print("\nContinue? Enter y or n: "); //NOte: could type any character other than y
            choice = sc.next().toLowerCase(); //permits y or Y
            sc.nextLine(); //must use nextLine() to capture EOL (end of line) character, otherwise could cause an infinite loop!
        }
    }

}