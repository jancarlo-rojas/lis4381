import java.util.Scanner;

public class Methods
{
    public static void getRequirements() 
    {
        //display operational messages
        System.out.println("Developer: Jancarlo Rojas");
        System.out.println("Program determines whether user-entered value is alpha, numeric, or special character.");
        System.out.println("\nReferences:\n"
                        + "ASCII Background: https://en.wikipedia.org/wiki/ASCII\n"
                        + "ASCII Character Table: https://www.ascii-code.com/\n"
                        + "Lookup Tables: https://www.lookuptables.com/");
        
        System.out.println(); //print blank line
    }

    public static void determineChar()
    {
        Scanner sc = new Scanner(System.in);

        System.out.print("Enter character: ");
        //next() function returns next token
        //Token = smallest element of a program meanginful to compiler/interpreter
        //Generally, identifiers, keywords, literals, operators, and punctuations
        //Example: "I like this" ("I" is 1st token, "like" is second token, "this" is third token)
        char ch = sc.next().charAt(0); //capture first character from first token

        //test for alpha characters
        if((ch >= 'a' && ch <= 'z') || (ch >= 'A' && ch <= 'Z'))
        {
            System.out.println(ch + " is alpha. ASCII value: " + (int) ch);
        }

        //test for numeric characters
        else if (ch >= '0' && ch <= '9')
        {
            System.out.println(ch + " is numeric. ASCII value: " + (int) ch);
        }

        //otherwise, msut be a special character
        else
        {
            System.out.println(ch + " is a special character. ASCII value: " + (int) ch);
        }
    }

}